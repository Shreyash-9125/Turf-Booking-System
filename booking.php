<?php

session_start();

require_once "configuration/database.php";


/* =====================================================
   LOGIN CHECK
===================================================== */

if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {

    header("Location: login.php");
    exit();

}


/* =====================================================
   GET LOGGED-IN USER MOBILE FROM SESSION
===================================================== */

$user_mobile = $_SESSION["user_mobile"] ?? "";

if (empty($user_mobile)) {

    header("Location: login.php");
    exit();

}


/* =====================================================
   AJAX: GET ALREADY-BOOKED SLOTS FOR A DATE
===================================================== */
if (
    $_SERVER["REQUEST_METHOD"] === "GET" &&
    isset($_GET["ajax"]) &&
    $_GET["ajax"] === "slots"
) {
    header("Content-Type: application/json; charset=utf-8");

    $date = $_GET["date"] ?? "";
    $parsedDate = DateTime::createFromFormat("!Y-m-d", $date);

    if (!$parsedDate || $parsedDate->format("Y-m-d") !== $date) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid date"]);
        exit();
    }

    $slotsSql = "SELECT time_slot FROM booking WHERE booking_date = ?";
    $slotsStmt = $conn->prepare($slotsSql);

    if (!$slotsStmt) {
        http_response_code(500);
        echo json_encode(["error" => "Unable to load booked slots"]);
        exit();
    }

    $slotsStmt->bind_param("s", $date);
    $slotsStmt->execute();
    $slotsResult = $slotsStmt->get_result();

    $bookedSlots = [];
    while ($slotRow = $slotsResult->fetch_assoc()) {
        $bookedSlots[] = $slotRow["time_slot"];
    }

    $slotsStmt->close();
    echo json_encode($bookedSlots);
    exit();
}


/* =====================================================
   AJAX: GET TURF CLOSED DATES
   Admin manages these dates in admin dashboard.
===================================================== */
if (
    $_SERVER["REQUEST_METHOD"] === "GET" &&
    isset($_GET["ajax"]) &&
    $_GET["ajax"] === "closed_dates"
) {
    header("Content-Type: application/json; charset=utf-8");

    $closedDates = [];

    $closedStmt = $conn->prepare(
        "SELECT DATE_FORMAT(closed_date, '%Y-%m-%d') AS closed_date
         FROM turf_closed_dates
         WHERE closed_date >= CURDATE()
         ORDER BY closed_date ASC"
    );

    if (!$closedStmt) {
        http_response_code(500);
        echo json_encode(["error" => "Unable to load closed dates"]);
        exit();
    }

    $closedStmt->execute();
    $closedResult = $closedStmt->get_result();

    while ($closedRow = $closedResult->fetch_assoc()) {
        $closedDates[] = $closedRow["closed_date"];
    }

    $closedStmt->close();
    echo json_encode($closedDates);
    exit();
}

$message = "";
$messageType = "";

// Booking details are submitted to payment.php.
// A booking must only be inserted after Razorpay payment is verified.

?>


<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Book Your Slot - 5 Star Turf</title>

<!-- Date picker supports disabling individual dates closed by admin. -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">


<style>

/* =====================================================
   RESET
===================================================== */

* {

    margin: 0;
    padding: 0;
    box-sizing: border-box;

}


/* =====================================================
   BODY
===================================================== */

body {

    font-family:
        "Segoe UI",
        Arial,
        sans-serif;

    background:
        linear-gradient(
            135deg,
            #f2fff5,
            #ffffff
        );

    color: #17351f;

    min-height: 100vh;

}


/* =====================================================
   NAVBAR
===================================================== */

.navbar {

    height: 72px;

    background: white;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 7%;

    box-shadow:
        0 4px 20px rgba(0, 0, 0, 0.06);

    position: sticky;

    top: 0;

    z-index: 100;

}


.logo {

    font-size: 25px;

    font-weight: 800;

    color: #15803d;

}


.nav-links {

    display: flex;

    align-items: center;

    gap: 25px;

}


.nav-links a {

    text-decoration: none;

    color: #25432c;

    font-weight: 600;

}


.nav-links a:hover {

    color: #15803d;

}


.logout {

    background: #15803d;

    color: white !important;

    padding: 9px 18px;

    border-radius: 8px;

}


/* =====================================================
   MAIN CONTAINER
===================================================== */

.container {

    width: 90%;

    max-width: 1100px;

    margin: 45px auto 70px;

}


/* =====================================================
   PAGE HEADER
===================================================== */

.page-header {

    text-align: center;

    margin-bottom: 35px;

}


.page-header h1 {

    font-size: 38px;

    color: #14532d;

    margin-bottom: 8px;

}


.page-header p {

    color: #6b7d70;

    font-size: 16px;

}


/* =====================================================
   BOOKING CARD
===================================================== */

.booking-card {

    background: white;

    border-radius: 22px;

    padding: 35px;

    box-shadow:
        0 15px 45px rgba(21, 128, 61, 0.10);

    border: 1px solid #e5f0e8;

}


/* =====================================================
   MESSAGE
===================================================== */

.message {

    padding: 14px 18px;

    border-radius: 10px;

    margin-bottom: 25px;

    text-align: center;

    font-weight: 600;

}


.success {

    background: #dcfce7;

    color: #166534;

    border: 1px solid #bbf7d0;

}


.error {

    background: #fee2e2;

    color: #991b1b;

    border: 1px solid #fecaca;

}


/* =====================================================
   SECTION
===================================================== */

.section {

    margin-bottom: 35px;

}


.section-title {

    display: flex;

    align-items: center;

    gap: 10px;

    margin-bottom: 18px;

}


.section-number {

    width: 32px;

    height: 32px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #dcfce7;

    color: #15803d;

    font-weight: 800;

}


.section-title h2 {

    font-size: 19px;

    color: #1b3824;

}


/* =====================================================
   DATE
===================================================== */

.date-box {

    max-width: 350px;

}


.date-box input {

    width: 100%;

    padding: 15px 18px;

    border: 2px solid #e2ebe5;

    border-radius: 12px;

    font-size: 16px;

    outline: none;

    color: #25412d;

}


.date-box input:focus {

    border-color: #22a447;

    box-shadow:
        0 0 0 4px rgba(34, 164, 71, 0.08);

}


/* =====================================================
   TIME SLOT
===================================================== */

.time-grid {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 13px;

}


.time-option input {

    display: none;

}


.time-option label {

    display: block;

    text-align: center;

    padding: 15px 8px;

    border: 2px solid #e3ebe5;

    border-radius: 12px;

    cursor: pointer;

    font-weight: 600;

    color: #35523d;

    background: white;

    transition: 0.2s;

}


.time-option label:hover {

    border-color: #54b96e;

    transform: translateY(-2px);

}


.time-option input:checked + label {

    background: #15803d;

    border-color: #15803d;

    color: white;

    box-shadow:
        0 7px 18px rgba(21, 128, 61, 0.22);

}

/* Slots already booked in the database appear red and cannot be selected. */
.time-option.booked label {
    background: #fee2e2;
    border: 2px solid #dc2626;
    color: #991b1b;
    cursor: not-allowed;
    opacity: 0.95;
    transform: none;
}

.time-option.booked label:hover {
    border-color: #dc2626;
    transform: none;
}

.time-option.booked label::after {
    content: " BOOKED";
    display: block;
    margin-top: 4px;
    font-size: 10px;
    font-weight: 800;
}

.time-option.booked input:checked + label {
    background: #fee2e2;
    border-color: #dc2626;
    color: #991b1b;
    box-shadow: none;
}


/* =====================================================
   SPORT
===================================================== */

.sport-grid {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 18px;

}


.sport-card input {

    display: none;

}


.sport-card label {

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 10px;

    min-height: 135px;

    border: 2px solid #e3ebe5;

    border-radius: 16px;

    cursor: pointer;

    background: white;

    transition: 0.2s;

}


.sport-icon {

    font-size: 42px;

}


.sport-name {

    font-size: 17px;

    font-weight: 700;

    color: #2b4933;

}


.sport-card label:hover {

    border-color: #54b96e;

    transform: translateY(-3px);

}


.sport-card input:checked + label {

    background: #f0fff4;

    border-color: #15803d;

    box-shadow:
        0 0 0 3px rgba(21, 128, 61, 0.08);

}


.sport-card input:checked + label .sport-name {

    color: #15803d;

}


/* =====================================================
   PLAYERS
===================================================== */

.player-box {

    width: 220px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    border: 2px solid #e3ebe5;

    border-radius: 14px;

    padding: 8px;

    background: white;

}


.player-btn {

    width: 42px;

    height: 42px;

    border: none;

    border-radius: 10px;

    background: #e8f7ec;

    color: #15803d;

    font-size: 25px;

    font-weight: 700;

    cursor: pointer;

}


.player-btn:hover {

    background: #15803d;

    color: white;

}


.player-count {

    font-size: 22px;

    font-weight: 800;

    min-width: 45px;

    text-align: center;

    color: #21482b;

}


.player-info {

    margin-top: 10px;

    color: #7a8a7d;

    font-size: 13px;

}


/* =====================================================
   SUMMARY
===================================================== */

.summary {

    background:
        linear-gradient(
            135deg,
            #f0fff4,
            #f8fffa
        );

    border: 1px solid #d8efde;

    border-radius: 17px;

    padding: 23px;

    margin-top: 10px;

}


.summary-title {

    font-size: 18px;

    font-weight: 800;

    color: #14532d;

    margin-bottom: 15px;

}


.summary-row {

    display: flex;

    justify-content: space-between;

    padding: 9px 0;

    border-bottom: 1px dashed #d9e8dc;

}


.summary-row:last-child {

    border-bottom: none;

}


.summary-row span:first-child {

    color: #718075;

}


.summary-row span:last-child {

    font-weight: 700;

    color: #23452c;

}


/* =====================================================
   BOOK BUTTON
===================================================== */

.book-btn {

    width: 100%;

    border: none;

    padding: 17px;

    border-radius: 13px;

    background:
        linear-gradient(
            135deg,
            #15803d,
            #22a447
        );

    color: white;

    font-size: 18px;

    font-weight: 800;

    cursor: pointer;

    margin-top: 25px;

    box-shadow:
        0 9px 22px rgba(21, 128, 61, 0.25);

    transition: 0.2s;

}


.book-btn:hover {

    transform: translateY(-2px);

}


/* =====================================================
   RESPONSIVE
===================================================== */

@media (max-width: 800px) {

    .time-grid {

        grid-template-columns:
            repeat(2, 1fr);

    }


    .sport-grid {

        grid-template-columns:
            1fr;

    }


    .booking-card {

        padding: 22px;

    }


    .page-header h1 {

        font-size: 30px;

    }

}


@media (max-width: 500px) {

    .navbar {

        padding: 0 5%;

    }


    .nav-links {

        gap: 8px;

    }


    .nav-links a:not(.logout) {

        display: none;

    }

}

</style>

</head>


<body>


<!-- =====================================================
     NAVBAR
===================================================== -->

<nav class="navbar">

    <div class="logo">
        ⚽ 5 Star Turf
    </div>


    <div class="nav-links">

        <a href="index.php">
            Home
        </a>

        <a href="booking.php">
            Booking
        </a>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</nav>



<!-- =====================================================
     MAIN
===================================================== -->

<div class="container">


    <div class="page-header">

        <h1>
            Book Your Turf
        </h1>

        <p>
            Choose your date, time, sport and number of players
        </p>

    </div>



    <div class="booking-card">


        <?php if ($message != ""): ?>

            <div class="message <?php echo $messageType; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>



        <form
            method="POST"
            action="payment.php"
        >


            <!-- =================================================
                 DATE
            ================================================== -->

            <div class="section">

                <div class="section-title">

                    <div class="section-number">
                        1
                    </div>

                    <h2>
                        Select Date
                    </h2>

                </div>


                <div class="date-box">

                    <input
                        type="text"
                        name="booking_date"
                        id="bookingDate"
                        value="<?php echo date('Y-m-d'); ?>"
                        placeholder="Select booking date"
                        autocomplete="off"
                        required
                    >

                </div>

            </div>



            <!-- =================================================
                 TIME
            ================================================== -->

            <div class="section">

                <div class="section-title">

                    <div class="section-number">
                        2
                    </div>

                    <h2>
                        Select Time Slot
                    </h2>

                </div>


                <div class="time-grid">


                    <?php

                    $timeSlots = [

                        "6:00 AM - 7:00 AM",

                        "7:00 AM - 8:00 AM",

                        "8:00 AM - 9:00 AM",

                        "9:00 AM - 10:00 AM",

                        "4:00 PM - 5:00 PM",

                        "5:00 PM - 6:00 PM",

                        "6:00 PM - 7:00 PM",

                        "7:00 PM - 8:00 PM",

                        "8:00 PM - 9:00 PM",

                        "9:00 PM - 10:00 PM"

                    ];


                    foreach ($timeSlots as $index => $slot):

                    ?>

                    <div class="time-option">

                        <input
                            type="radio"
                            name="time_slot"
                            id="slot<?php echo $index; ?>"
                            value="<?php echo htmlspecialchars($slot); ?>"
                            required
                        >


                        <label for="slot<?php echo $index; ?>">

                            <?php echo htmlspecialchars($slot); ?>

                        </label>

                    </div>

                    <?php endforeach; ?>


                </div>

            </div>


 
<!-- =================================================
     SPORT
================================================== -->

<div class="section">

    <div class="section-title">

        <div class="section-number">
            3
        </div>

        <h2>
            Select Sport
        </h2>

    </div>

    <div class="sport-grid">

        <!-- Football -->
        <div class="sport-card">

            <input
                type="radio"
                name="sport"
                id="football"
                value="Football"
                required
            >

            <label for="football">

                <span class="sport-icon">⚽</span>

                <span class="sport-name">
                    Football
                </span>

            </label>

        </div>

        <!-- Cricket -->
        <div class="sport-card">

            <input
                type="radio"
                name="sport"
                id="cricket"
                value="Cricket"
            >

            <label for="cricket">

                <span class="sport-icon">🏏</span>

                <span class="sport-name">
                    Cricket
                </span>

            </label>

        </div>

        <!-- Box Cricket -->
        <div class="sport-card">

            <input
                type="radio"
                name="sport"
                id="boxcricket"
                value="Box Cricket"
            >

            <label for="boxcricket">

                <span class="sport-icon">🏏</span>

                <span class="sport-name">
                    Box Cricket
                </span>

            </label>

        </div>

        <!-- Tennis -->
        <div class="sport-card">

            <input
                type="radio"
                name="sport"
                id="tennis"
                value="Tennis"
            >

            <label for="tennis">

                <span class="sport-icon">🎾</span>

                <span class="sport-name">
                    Tennis
                </span>

            </label>

        </div>

        <!-- Badminton -->
        <div class="sport-card">

            <input
                type="radio"
                name="sport"
                id="badminton"
                value="Badminton"
            >

            <label for="badminton">

                <span class="sport-icon">🏸</span>

                <span class="sport-name">
                    Badminton
                </span>

            </label>

        </div>

        <!-- Volleyball -->
        <div class="sport-card">

            <input
                type="radio"
                name="sport"
                id="volleyball"
                value="Volleyball"
            >

            <label for="volleyball">

                <span class="sport-icon">🏐</span>

                <span class="sport-name">
                    Volleyball
                </span>

            </label>

        </div>

    </div>

</div>
```

            <!-- =================================================
                 PLAYERS
            ================================================== -->

            <div class="section">

                <div class="section-title">

                    <div class="section-number">
                        4
                    </div>

                    <h2>
                        Number of Players
                    </h2>

                </div>


                <div class="player-box">


                    <button
                        type="button"
                        class="player-btn"
                        onclick="changePlayers(-1)"
                    >
                        −
                    </button>


                    <span
                        class="player-count"
                        id="playerCount"
                    >
                        1
                    </span>


                    <button
                        type="button"
                        class="player-btn"
                        onclick="changePlayers(1)"
                    >
                        +
                    </button>


                </div>


                <div class="player-info">
                    Maximum 30 players
                </div>


                <input
                    type="hidden"
                    name="players"
                    id="players"
                    value="1"
                >

            </div>



            <!-- =================================================
                 SUMMARY
            ================================================== -->

            <div class="summary">

                <div class="summary-title">
                    Booking Summary
                </div>


                <div class="summary-row">

                    <span>
                        Date
                    </span>

                    <span id="summaryDate">
                        Not selected
                    </span>

                </div>


                <div class="summary-row">

                    <span>
                        Time
                    </span>

                    <span id="summaryTime">
                        Not selected
                    </span>

                </div>


                <div class="summary-row">

                    <span>
                        Sport
                    </span>

                    <span id="summarySport">
                        Not selected
                    </span>

                </div>


                <div class="summary-row">

                    <span>
                        Players
                    </span>

                    <span id="summaryPlayers">
                        1
                    </span>

                </div>


            </div>



            <!-- =================================================
                 BOOK NOW
            ================================================== -->

            <button
                type="submit"
                class="book-btn"
            >
                BOOK NOW
            </button>


        </form>


    </div>

</div>



<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>

/* =====================================================
   PLAYER COUNTER
===================================================== */

let players = 1;


function changePlayers(value) {

    players = players + value;


    if (players < 1) {

        players = 1;

    }


    if (players > 30) {

        players = 30;

    }


    document.getElementById("playerCount").innerText =
        players;


    document.getElementById("players").value =
        players;


    document.getElementById("summaryPlayers").innerText =
        players;

}


/* =====================================================
   DATE SUMMARY
===================================================== */

const bookingDateInput = document.getElementById("bookingDate");
let closedDates = [];

async function loadClosedDates() {
    try {
        const response = await fetch(
            "booking.php?ajax=closed_dates",
            { headers: { "Accept": "application/json" } }
        );

        if (!response.ok) {
            throw new Error("Could not load closed dates");
        }

        const dates = await response.json();

        if (!Array.isArray(dates)) {
            throw new Error("Invalid closed dates response");
        }

        closedDates = dates;

        // Initialize date picker only after admin's blocked dates are loaded.
        flatpickr(bookingDateInput, {
            dateFormat: "Y-m-d",
            minDate: "today",
            disable: closedDates,
            defaultDate: bookingDateInput.value || "today",
            onChange: function () {
                bookingDateInput.dispatchEvent(new Event("change"));
            }
        });

        // Load booked slots and update summary for the default date.
        bookingDateInput.dispatchEvent(new Event("change"));

    } catch (error) {
        console.error("Error loading closed dates:", error);
        bookingDateInput.disabled = true;
        alert("Unable to load available dates. Please refresh the page and try again.");
    }
}

loadClosedDates();

document
    .getElementById("bookingDate")
    .addEventListener("change", function () {

        if (this.value) {

            const date =
                new Date(this.value + "T00:00:00");


            const formatted =
                date.toLocaleDateString(
                    "en-IN",
                    {
                        day: "2-digit",
                        month: "short",
                        year: "numeric"
                    }
                );


            document
                .getElementById("summaryDate")
                .innerText = formatted;

        } else {
            document.getElementById("summaryDate").innerText = "Not selected";
        }

    });

// Initialize the date summary for today's default date on page load.
if (document.getElementById("bookingDate").value) {
    document.getElementById("bookingDate").dispatchEvent(new Event("change"));
}


/* =====================================================
   LOAD BOOKED SLOTS FROM DATABASE
===================================================== */
let slotRequestNumber = 0;

async function loadBookedSlots(date) {
    const thisRequest = ++slotRequestNumber;
    const slotRadios = document.querySelectorAll('.time-option input[name="time_slot"]');

    // Reset the slots before loading the selected date's bookings.
    slotRadios.forEach(function (radio) {
        radio.disabled = false;
        radio.checked = false;
        radio.parentElement.classList.remove("booked");
    });
    document.getElementById("summaryTime").innerText = "Not selected";

    if (!date) return;

    try {
        const response = await fetch(
            "booking.php?ajax=slots&date=" + encodeURIComponent(date),
            { headers: { "Accept": "application/json" } }
        );
        if (!response.ok) throw new Error("Could not load booked slots");

        const bookedSlots = await response.json();
        // Ignore an old response if the user has changed the date again.
        if (thisRequest !== slotRequestNumber) return;

        slotRadios.forEach(function (radio) {
            if (bookedSlots.includes(radio.value)) {
                radio.disabled = true;
                radio.checked = false;
                radio.parentElement.classList.add("booked");
            }
        });
    } catch (error) {
        console.error("Error loading booked slots:", error);
    }
}

bookingDateInput.addEventListener("change", function () {
    loadBookedSlots(this.value);
});

// Also load booked slots if the date is already populated when the page opens.
if (bookingDateInput.value) {
    loadBookedSlots(bookingDateInput.value);
}


/* =====================================================
   TIME SUMMARY
===================================================== */

document
    .querySelectorAll(
        'input[name="time_slot"]'
    )
    .forEach(function (radio) {

        radio.addEventListener(
            "change",
            function () {

                document
                    .getElementById("summaryTime")
                    .innerText = this.value;

            }
        );

    });


/* =====================================================
   SPORT SUMMARY
===================================================== */

document
    .querySelectorAll(
        'input[name="sport"]'
    )
    .forEach(function (radio) {

        radio.addEventListener(
            "change",
            function () {

                document
                    .getElementById("summarySport")
                    .innerText = this.value;

            }
        );

    });

</script>


</body>

</html>