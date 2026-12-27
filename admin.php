<?php
session_start();

require_once "configuration/database.php";

/* ADMIN LOGIN CHECK */
if (
    !isset($_SESSION["admin_logged_in"]) ||
    $_SESSION["admin_logged_in"] !== true
) {
    header("Location: adminlogin.php");
    exit();
}

$message = "";
$error = "";

/* CLOSED DATE MANAGEMENT TABLE */
$conn->query("
    CREATE TABLE IF NOT EXISTS turf_closed_dates (
        id INT AUTO_INCREMENT PRIMARY KEY,
        closed_date DATE NOT NULL UNIQUE,
        reason VARCHAR(255) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");

/* BLOCK / UNBLOCK TURF DATES */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? "";

    if ($action === "block_date") {
        $closedDate = $_POST["closed_date"] ?? "";
        $reason = trim($_POST["closed_reason"] ?? "");

        if (!$closedDate || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $closedDate)) {
            $error = "Please select a valid date.";
        } elseif ($closedDate < date("Y-m-d")) {
            $error = "Past dates cannot be blocked.";
        } else {
            $stmt = $conn->prepare(
                "INSERT INTO turf_closed_dates (closed_date, reason) VALUES (?, ?)"
            );
            $stmt->bind_param("ss", $closedDate, $reason);
            if ($stmt->execute()) {
                $message = "Turf closed successfully for " . date("d-m-Y", strtotime($closedDate)) . ".";
            } else {
                $error = $stmt->errno === 1062 ? "This date is already blocked." : "Unable to block this date.";
            }
            $stmt->close();
        }
    } elseif ($action === "unblock_date") {
        $closedId = filter_var($_POST["closed_id"] ?? "", FILTER_VALIDATE_INT);
        if (!$closedId) {
            $error = "Invalid blocked date.";
        } else {
            $stmt = $conn->prepare("DELETE FROM turf_closed_dates WHERE id = ?");
            $stmt->bind_param("i", $closedId);
            if ($stmt->execute() && $stmt->affected_rows > 0) {
                $message = "Date unblocked successfully. Users can book this date now.";
            } else {
                $error = "Unable to unblock this date.";
            }
            $stmt->close();
        }
    }
}


$sports = [
    "Football",
    "Cricket",
    "Box Cricket",
    "Tennis",
    "Badminton",
    "Volleyball"
];

$slots = [];

for ($hour = 6; $hour < 22; $hour++) {
    if ($hour >= 10 && $hour < 16) {
        continue;
    }

    $start = date("g:i A", strtotime("$hour:00"));
    $end = date("g:i A", strtotime(($hour + 1) . ":00"));

    $slots[] = "$start - $end";
}

/* MANUAL CASH BOOKING */
if ($_SERVER["REQUEST_METHOD"] === "POST" && !in_array($_POST["action"] ?? "", ["block_date", "unblock_date"], true)) {

    $mobile = trim($_POST["mobile"] ?? "");
    $date = $_POST["booking_date"] ?? "";
    $slot = $_POST["time_slot"] ?? "";
    $sport = $_POST["sport"] ?? "";
    $players = filter_var(
        $_POST["players"] ?? "",
        FILTER_VALIDATE_INT
    );

    $paymentStatus = $_POST["payment_status"] ?? "PAID";

    if (
        !preg_match('/^[0-9]{10}$/', $mobile) ||
        !$date ||
        !in_array($slot, $slots, true) ||
        !in_array($sport, $sports, true) ||
        $players === false ||
        $players < 1 ||
        !in_array($paymentStatus, ["PAID", "PENDING"], true)
    ) {
        $error = "Please enter valid booking details.";
    } elseif ($date < date("Y-m-d")) {
        $error = "Past-date bookings are not allowed.";
    } else {

        try {
            $conn->begin_transaction();

            /* PREVENT ADMIN BOOKING ON A CLOSED DATE */
            $closedCheck = $conn->prepare(
                "SELECT id FROM turf_closed_dates WHERE closed_date = ? LIMIT 1"
            );
            $closedCheck->bind_param("s", $date);
            $closedCheck->execute();
            $isClosed = $closedCheck->get_result()->num_rows > 0;
            $closedCheck->close();

            if ($isClosed) {
                throw new Exception("The turf is closed on this date. Booking is not allowed.");
            }

            /* FIND EXISTING CUSTOMER */
            $stmt = $conn->prepare(
                "SELECT id FROM user WHERE contact_number = ? LIMIT 1"
            );
            $stmt->bind_param("s", $mobile);
            $stmt->execute();

            $userResult = $stmt->get_result();
            $user = $userResult->fetch_assoc();
            $stmt->close();

            if (!$user) {
                throw new Exception(
                    "Customer not found. Register the customer first."
                );
            }

            $userId = (int) $user["id"];

            /* CHECK SLOT AVAILABILITY */
            $stmt = $conn->prepare(
                "SELECT id FROM booking
                 WHERE booking_date = ?
                 AND time_slot = ?
                 LIMIT 1"
            );

            $stmt->bind_param("ss", $date, $slot);
            $stmt->execute();

            $booked = $stmt->get_result()->num_rows > 0;
            $stmt->close();

            if ($booked) {
                throw new Exception(
                    "This slot is already booked."
                );
            }

            /* INSERT MANUAL BOOKING */
            $paymentMethod = "CASH";
            $paymentId = null;

            $stmt = $conn->prepare(
                "INSERT INTO booking
                (
                    user_id,
                    booking_date,
                    time_slot,
                    sport,
                    players,
                    payment_status,
                    payment_method,
                    payment_id,
                    created_at
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
            );

            $stmt->bind_param(
                "isssisss",
                $userId,
                $date,
                $slot,
                $sport,
                $players,
                $paymentStatus,
                $paymentMethod,
                $paymentId
            );

            $stmt->execute();
            $stmt->close();

            $conn->commit();

            $message = "Manual cash booking created successfully.";

        } catch (Throwable $e) {

            $conn->rollback();

            if ($e instanceof mysqli_sql_exception) {
                error_log($e->getMessage());
                $error = "Database error occurred. Please check the database structure.";
            } else {
                $error = $e->getMessage();
            }
        }
    }
}

/* DASHBOARD STATISTICS */
$totalBookings = 0;
$todayBookings = 0;
$todaySlots = 0;

$result = $conn->query(
    "SELECT COUNT(*) AS total FROM booking"
);
if ($result) {
    $totalBookings = (int) $result->fetch_assoc()["total"];
}

$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM booking
     WHERE booking_date = ?"
);
$today = date("Y-m-d");
$stmt->bind_param("s", $today);
$stmt->execute();
$todayBookings = (int) $stmt->get_result()->fetch_assoc()["total"];
$stmt->close();

$todaySlots = $todayBookings;

/* ALL BOOKINGS */
$bookings = $conn->query(
    "SELECT
        b.id,
        b.user_id,
        b.booking_date,
        b.time_slot,
        b.sport,
        b.players,
        b.payment_status,
        b.payment_method,
        b.created_at,
        u.contact_number
     FROM booking b
     LEFT JOIN user u ON b.user_id = u.id
     ORDER BY b.booking_date DESC, b.time_slot ASC"
);

/* ALL BLOCKED DATES */
$closedDates = $conn->query(
    "SELECT id, closed_date, reason, created_at
     FROM turf_closed_dates
     WHERE closed_date >= CURDATE()
     ORDER BY closed_date ASC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>5 Star Turf - Admin Dashboard</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f6f4;
    color: #222;
}

.header {
    background: #146c2e;
    color: white;
    padding: 18px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.header h2 {
    margin: 0;
}

.logout {
    background: white;
    color: #146c2e;
    padding: 10px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
}

.container {
    max-width: 1400px;
    margin: auto;
    padding: 25px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 18px;
    margin-bottom: 25px;
}

.stat-card, .panel {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,.06);
}

.stat-card h3 {
    color: #146c2e;
    margin-top: 0;
}

.stat-card p {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 0;
}

.panel {
    margin-bottom: 25px;
}

.panel h2 {
    color: #146c2e;
    margin-top: 0;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 7px;
}

input, select {
    width: 100%;
    padding: 11px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
}

button {
    background: #146c2e;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 18px;
}

button:hover {
    background: #0c5120;
}

.success {
    background: #d9f7e2;
    color: #146c2e;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
}

.error {
    background: #ffe1e1;
    color: #a00000;
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1000px;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #eee;
    text-align: left;
}

th {
    background: #146c2e;
    color: white;
}

tr:hover {
    background: #f6fbf7;
}

.badge {
    padding: 5px 9px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: bold;
}

.paid {
    background: #d9f7e2;
    color: #146c2e;
}

.pending {
    background: #fff0c2;
    color: #8a5b00;
}

@media(max-width: 600px) {
    .container {
        padding: 12px;
    }

    .header {
        padding: 15px;
    }
}
</style>
</head>

<body>

<header class="header">
    <h2>5 Star Turf - Admin</h2>
    <a href="adminlogout.php" class="logout">Logout</a>
</header>

<main class="container">

    <h1>Admin Dashboard</h1>

    <?php if ($message): ?>
        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

   

    <!-- MANUAL BOOKING -->
    <section class="panel">

        <h2>Manual Booking - Cash</h2>

        <p>
            Admin can create a booking without Razorpay.
            Enter the mobile number of an existing customer.
        </p>

        <form method="POST" action="">

            <div class="form-grid">

                <div>
                    <label>Customer Mobile Number</label>
                    <input
                        type="text"
                        name="mobile"
                        pattern="[0-9]{10}"
                        maxlength="10"
                        placeholder="10-digit mobile number"
                        required>
                </div>

                <div>
                    <label>Booking Date</label>
                    <input
                        type="date"
                        name="booking_date"
                        min="<?= date('Y-m-d') ?>"
                        value="<?= date('Y-m-d') ?>"
                        required>
                </div>

                <div>
                    <label>Time Slot</label>
                    <select name="time_slot" required>
                        <option value="">Select slot</option>
                        <?php foreach ($slots as $slot): ?>
                            <option value="<?= htmlspecialchars($slot) ?>">
                                <?= htmlspecialchars($slot) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Sport</label>
                    <select name="sport" required>
                        <option value="">Select sport</option>
                        <?php foreach ($sports as $sport): ?>
                            <option value="<?= htmlspecialchars($sport) ?>">
                                <?= htmlspecialchars($sport) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>Number of Players</label>
                    <input
                        type="number"
                        name="players"
                        min="1"
                        max="50"
                        required>
                </div>

                <div>
                    <label>Cash Payment Status</label>
                    <select name="payment_status" required>
                        <option value="PAID">Cash Received - Paid</option>
                        <option value="PENDING">Cash Not Received - Pending</option>
                    </select>
                </div>

            </div>

            <button type="submit">
                Create Manual Booking
            </button>

        </form>

    </section>

    <!-- TURF CLOSED DATE MANAGEMENT -->
    <section class="panel">
        <h2>Turf Closed Date Management</h2>
        <p>Block a date when the turf is unavailable. Users will not be able to book any slot on that date.</p>

        <form method="POST" action="">
            <input type="hidden" name="action" value="block_date">
            <div class="form-grid">
                <div>
                    <label>Closed Date</label>
                    <input type="date" name="closed_date" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div>
                    <label>Reason (Optional)</label>
                    <input type="text" name="closed_reason" maxlength="255"
                           placeholder="e.g. Maintenance, Private Event">
                </div>
            </div>
            <button type="submit">Block Date</button>
        </form>

        <h3 style="margin-top:25px;">Blocked Dates</h3>
        <div class="table-wrap">
            <table style="min-width:650px;">
                <thead>
                    <tr><th>Date</th><th>Reason</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if ($closedDates && $closedDates->num_rows > 0): ?>
                        <?php while ($closed = $closedDates->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars(date("d-m-Y", strtotime($closed["closed_date"]))) ?></td>
                                <td><?= htmlspecialchars($closed["reason"] ?: "Not specified") ?></td>
                                <td>
                                    <form method="POST" action="" style="margin:0;">
                                        <input type="hidden" name="action" value="unblock_date">
                                        <input type="hidden" name="closed_id" value="<?= (int)$closed["id"] ?>">
                                        <button type="submit" style="margin:0;background:#b42318;"
                                            onclick="return confirm('Unblock this date? Users will be able to book it again.');">
                                            Unblock
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No blocked dates found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- ALL BOOKINGS -->
    <section class="panel">

        <h2>All Turf Bookings</h2>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Customer Mobile</th>
                        <th>Date</th>
                        <th>Time Slot</th>
                        <th>Sport</th>
                        <th>Players</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                        <th>Created At</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($bookings && $bookings->num_rows > 0): ?>

                    <?php while ($row = $bookings->fetch_assoc()): ?>

                        <tr>
                            <td><?= (int)$row["id"] ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $row["contact_number"] ?? "Unknown"
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["booking_date"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["time_slot"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["sport"]) ?>
                            </td>

                            <td><?= (int)$row["players"] ?></td>

                            <td>
                                <?= htmlspecialchars(
                                    $row["payment_method"] ?? "ONLINE"
                                ) ?>
                            </td>

                            <td>
                                <span class="badge
                                    <?= $row["payment_status"] === "PAID"
                                        ? "paid"
                                        : "pending" ?>">
                                    <?= htmlspecialchars(
                                        $row["payment_status"] ?? "PENDING"
                                    ) ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["created_at"]) ?>
                            </td>
                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9">No bookings found.</td>
                    </tr>

                <?php endif; ?>

                </tbody>
            </table>

        </div>

    </section>

</main>

</body>
</html>