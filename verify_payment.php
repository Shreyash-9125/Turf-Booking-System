<?php
session_start();

require_once __DIR__ . "/configuration/database.php";
require_once __DIR__ . "/razorpay_config.php";

// Check login
if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true ||
    empty($_SESSION["user_mobile"])
) {
    header("Location: login.php");
    exit();
}

function showMessage($title, $message)
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= htmlspecialchars($title) ?> - 5 Star Turf</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f2fff5;
                text-align: center;
                padding: 60px 15px;
            }
            .box {
                max-width: 500px;
                margin: auto;
                background: white;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 5px 25px #0001;
            }
            h2 { color: #15803d; }
            a {
                display: inline-block;
                margin-top: 15px;
                padding: 12px 20px;
                background: #15803d;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }
        </style>
    </head>
    <body>
        <div class="box">
            <h2><?= htmlspecialchars($title) ?></h2>
            <p><?= htmlspecialchars($message) ?></p>
            <a href="booking.php">Back to Booking</a>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Verify that a booking and order are waiting for payment.
$pending = $_SESSION["pending_turf_booking"] ?? null;

if (
    !is_array($pending) ||
    empty($pending["order_id"]) ||
    empty($pending["user_id"]) ||
    !isset($pending["amount"]) ||
    (int)$pending["amount"] !== TURF_SLOT_PRICE_PAISE
) {
    showMessage(
        "Verification Failed",
        "No valid pending booking was found. Please start a new booking."
    );
}

// Read payment details returned by Razorpay Checkout.
$paymentId = $_POST["razorpay_payment_id"] ?? "";
$orderId = $_POST["razorpay_order_id"] ?? "";
$signature = $_POST["razorpay_signature"] ?? "";

if (
    !is_string($paymentId) ||
    !is_string($orderId) ||
    !is_string($signature) ||
    !preg_match('/^pay_[A-Za-z0-9]+$/', $paymentId) ||
    !preg_match('/^order_[A-Za-z0-9]+$/', $orderId) ||
    !preg_match('/^[a-fA-F0-9]{64}$/', $signature)
) {
    showMessage("Verification Failed", "Invalid payment response.");
}

// The order ID must match the order created by our server.
if (!hash_equals((string)$pending["order_id"], $orderId)) {
    showMessage("Verification Failed", "The payment order does not match.");
}

// Verify the Razorpay signature using the server-side secret.
$expectedSignature = hash_hmac(
    "sha256",
    $orderId . "|" . $paymentId,
    RAZORPAY_KEY_SECRET
);

if (!hash_equals($expectedSignature, $signature)) {
    showMessage(
        "Payment Verification Failed",
        "The payment signature is invalid. Your booking has not been confirmed."
    );
}

// Fetch payment details directly from Razorpay.
// Do not trust payment status supplied by the browser.
$ch = curl_init(
    "https://api.razorpay.com/v1/payments/" . rawurlencode($paymentId)
);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
    CURLOPT_USERPWD => RAZORPAY_KEY_ID . ":" . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER => ["Accept: application/json"],
    CURLOPT_TIMEOUT => 30
]);

$apiResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($apiResponse === false || $httpCode !== 200) {
    showMessage(
        "Payment Check Failed",
        "We could not confirm the payment with Razorpay. Please contact the turf administrator before trying again."
    );
}

$payment = json_decode($apiResponse, true);

// Confirm the payment belongs to this order and has the correct amount.
if (
    !is_array($payment) ||
    ($payment["id"] ?? "") !== $paymentId ||
    ($payment["order_id"] ?? "") !== $orderId ||
    (int)($payment["amount"] ?? 0) !== TURF_SLOT_PRICE_PAISE ||
    ($payment["currency"] ?? "") !== "INR"
) {
    showMessage(
        "Payment Verification Failed",
        "The payment details do not match this booking."
    );
}

// Only captured payments count as completed bookings.
if (($payment["status"] ?? "") !== "captured") {
    showMessage(
        "Payment Not Completed",
        "The payment is not captured yet. Your slot has not been confirmed."
    );
}

// Revalidate the logged-in user's database ID.
$userStmt = $conn->prepare(
    "SELECT id FROM `user` WHERE contact_number = ? LIMIT 1"
);

if (!$userStmt) {
    showMessage("Error", "Unable to verify your account.");
}

$userStmt->bind_param("s", $_SESSION["user_mobile"]);
$userStmt->execute();

$userResult = $userStmt->get_result();
$user = $userResult->fetch_assoc();
$userStmt->close();

if (
    !$user ||
    (int)$user["id"] !== (int)$pending["user_id"]
) {
    showMessage("Verification Failed", "The booking user could not be verified.");
}

// Validate the pending booking data.
$bookingDate = $pending["booking_date"] ?? "";
$timeSlot = $pending["time_slot"] ?? "";
$sport = $pending["sport"] ?? "";
$players = (int)($pending["players"] ?? 0);

$dateObject = DateTime::createFromFormat("!Y-m-d", $bookingDate);

if (
    !$dateObject ||
    $dateObject->format("Y-m-d") !== $bookingDate ||
    $bookingDate < date("Y-m-d") ||
    !in_array($timeSlot, [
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
    ], true) ||
    !in_array($sport, [
        "Football", "Cricket", "Box Cricket",
        "Tennis", "Badminton", "Volleyball"
    ], true) ||
    $players < 1 ||
    $players > 30
) {
    showMessage("Booking Error", "The pending booking details are invalid.");
}

// Use a transaction while checking availability and inserting the booking.
$conn->begin_transaction();

try {
    // Lock existing booking rows for this slot.
    // For reliable concurrent protection, also add the unique index
    // described below, after checking existing data.
    $checkStmt = $conn->prepare(
        "SELECT id FROM booking
         WHERE booking_date = ? AND time_slot = ?
         LIMIT 1 FOR UPDATE"
    );

    if (!$checkStmt) {
        throw new Exception("Could not check slot availability.");
    }

    $checkStmt->bind_param("ss", $bookingDate, $timeSlot);
    $checkStmt->execute();

    $existingBooking = $checkStmt->get_result()->fetch_assoc();
    $checkStmt->close();

    if ($existingBooking) {
        $conn->rollback();

        showMessage(
            "Slot Already Booked",
            "Payment was verified, but this slot has already been booked. Contact the turf administrator for a payment review."
        );
    }

    // Avoid inserting the same payment ID twice.
    $paymentCheck = $conn->prepare(
        "SELECT id FROM booking WHERE payment_id = ? LIMIT 1"
    );

    if (!$paymentCheck) {
        throw new Exception("Could not check payment record.");
    }

    $paymentCheck->bind_param("s", $paymentId);
    $paymentCheck->execute();

    $duplicatePayment = $paymentCheck->get_result()->fetch_assoc();
    $paymentCheck->close();

    if ($duplicatePayment) {
        $conn->rollback();

        showMessage(
            "Already Processed",
            "This payment has already been recorded."
        );
    }

    // Save only after successful server-side payment verification.
    $insertStmt = $conn->prepare(
        "INSERT INTO booking
            (user_id, booking_date, time_slot, sport, players,
             payment_status, payment_id)
         VALUES (?, ?, ?, ?, ?, 'PAID', ?)"
    );

    if (!$insertStmt) {
        throw new Exception("Could not prepare the booking record.");
    }

    $userId = (int)$pending["user_id"];

    $insertStmt->bind_param(
        "isssis",
        $userId,
        $bookingDate,
        $timeSlot,
        $sport,
        $players,
        $paymentId
    );

    if (!$insertStmt->execute()) {
        $insertStmt->close();
        throw new Exception("Could not save the booking.");
    }

    $insertStmt->close();

    $conn->commit();

    // Clear pending details only after booking is saved.
    unset($_SESSION["pending_turf_booking"]);

    showMessage(
        "Booking Confirmed!",
        "Your ₹5 payment was verified successfully. Your turf slot is booked."
    );

} catch (Throwable $e) {
    $conn->rollback();

    error_log("Turf booking save error: " . $e->getMessage());

    showMessage(
        "Booking Could Not Be Saved",
        "The payment may have succeeded, but the booking was not saved. Contact the turf administrator before retrying payment."
    );
}
?>