<?php
session_start();

require_once __DIR__ . "/configuration/database.php";
require_once __DIR__ . "/razorpay_config.php";

if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true ||
    empty($_SESSION["user_mobile"])
) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: booking.php");
    exit();
}

$booking_date = $_POST["booking_date"] ?? "";
$time_slot    = $_POST["time_slot"] ?? "";
$sport        = $_POST["sport"] ?? "";
$players      = filter_var(
    $_POST["players"] ?? null,
    FILTER_VALIDATE_INT
);

$allowedSlots = [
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

$allowedSports = [
    "Football",
    "Cricket",
    "Box Cricket",
    "Tennis",
    "Badminton",
    "Volleyball"
];

$dateObject = DateTime::createFromFormat("!Y-m-d", $booking_date);

if (
    !$dateObject ||
    $dateObject->format("Y-m-d") !== $booking_date ||
    $booking_date < date("Y-m-d") ||
    !in_array($time_slot, $allowedSlots, true) ||
    !in_array($sport, $allowedSports, true) ||
    $players === false ||
    $players < 1 ||
    $players > 30
) {
    exit("Invalid booking details. Please go back and try again.");
}

// Find the logged-in user.
$userStmt = $conn->prepare(
    "SELECT id FROM `user` WHERE contact_number = ? LIMIT 1"
);

if (!$userStmt) {
    exit("Unable to validate user.");
}

$userStmt->bind_param("s", $_SESSION["user_mobile"]);
$userStmt->execute();

$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();
$userStmt->close();

if (!$user) {
    exit("User not found. Please log in again.");
}

$user_id = (int) $user["id"];

// Prevent starting payment for an already-booked slot.
$checkStmt = $conn->prepare(
    "SELECT id FROM booking WHERE booking_date = ? AND time_slot = ? LIMIT 1"
);

if (!$checkStmt) {
    exit("Unable to check slot availability.");
}

$checkStmt->bind_param("ss", $booking_date, $time_slot);
$checkStmt->execute();

$alreadyBooked = $checkStmt->get_result()->num_rows > 0;
$checkStmt->close();

if ($alreadyBooked) {
    exit("Sorry! This slot is already booked. Please select another slot.");
}

if (
    RAZORPAY_KEY_ID === "rzp_test_YOUR_KEY_ID" ||
    RAZORPAY_KEY_SECRET === "YOUR_KEY_SECRET"
) {
    exit("Please add your Razorpay Test Key ID and Key Secret in razorpay_config.php.");
}

// Create a Razorpay order on the server.
$orderData = [
    "amount" => TURF_SLOT_PRICE_PAISE,
    "currency" => "INR",
    "receipt" => "turf_" . bin2hex(random_bytes(8)),
    "notes" => [
        "user_id" => (string) $user_id,
        "booking_date" => $booking_date,
        "time_slot" => $time_slot,
        "sport" => $sport
    ]
];

$ch = curl_init("https://api.razorpay.com/v1/orders");

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($orderData),
    CURLOPT_TIMEOUT => 30
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

curl_close($ch);

if ($response === false || $httpCode < 200 || $httpCode >= 300) {
    error_log("Razorpay order creation failed. HTTP: " . $httpCode . " " . $curlError);
    exit("Unable to start payment. Check your Test API keys and try again.");
}

$order = json_decode($response, true);

if (empty($order["id"])) {
    exit("Unable to create payment order. Please try again.");
}

// Keep booking details and the server-created order ID in the session.
// Do not trust the order ID submitted by the browser during verification.
$_SESSION["pending_turf_booking"] = [
    "user_id" => $user_id,
    "booking_date" => $booking_date,
    "time_slot" => $time_slot,
    "sport" => $sport,
    "players" => $players,
    "order_id" => $order["id"],
    "amount" => TURF_SLOT_PRICE_PAISE
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay for Turf Booking</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2fff5;
            text-align: center;
            padding: 40px 15px;
        }
        .box {
            background: white;
            max-width: 430px;
            margin: auto;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 5px 25px #0001;
        }
        button {
            padding: 13px 25px;
            border: 0;
            border-radius: 8px;
            background: #15803d;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="box">
    <h2>5 Star Turf</h2>
    <p><strong>Date:</strong> <?= htmlspecialchars($booking_date) ?></p>
    <p><strong>Time:</strong> <?= htmlspecialchars($time_slot) ?></p>
    <p><strong>Sport:</strong> <?= htmlspecialchars($sport) ?></p>
    <p><strong>Players:</strong> <?= (int) $players ?></p>
    <h3>Amount to Pay: ₹5</h3>
    <p>Test Mode payment — no real money will be deducted.</p>
    <button type="button" id="payButton">Pay ₹5</button>
    <p><a href="booking.php">Cancel and go back</a></p>
</div>

<script>
const options = {
    key: <?= json_encode(RAZORPAY_KEY_ID) ?>,
    amount: <?= (int) TURF_SLOT_PRICE_PAISE ?>,
    currency: "INR",
    name: "5 Star Turf",
    description: "Turf slot booking",
    order_id: <?= json_encode($order["id"]) ?>,

    handler: function (response) {
        const form = document.createElement("form");
        form.method = "POST";
        form.action = "verify_payment.php";

        [
            ["razorpay_payment_id", response.razorpay_payment_id],
            ["razorpay_order_id", response.razorpay_order_id],
            ["razorpay_signature", response.razorpay_signature]
        ].forEach(function (item) {
            const input = document.createElement("input");
            input.type = "hidden";
            input.name = item[0];
            input.value = item[1];
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    },

    modal: {
        ondismiss: function () {
            alert("Payment cancelled. Your slot is not confirmed.");
        }
    },

    theme: {
        color: "#15803d"
    }
};

document.getElementById("payButton").addEventListener("click", function () {
    const checkout = new Razorpay(options);

    checkout.on("payment.failed", function () {
        alert("Payment failed. Your slot is not confirmed.");
    });

    checkout.open();
});
</script>
</body>
</html>