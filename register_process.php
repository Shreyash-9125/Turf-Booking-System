<?php

require_once "configuration/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: registration.php");
    exit();
}

$name = trim($_POST["name"] ?? "");
$contact = trim($_POST["contact"] ?? "");
$city = trim($_POST["city"] ?? "");

/* Validate Name */
if (!preg_match("/^[a-zA-Z ]{2,50}$/", $name)) {
    die("Invalid name.");
}

/* Validate Mobile Number */
if (!preg_match("/^[6-9][0-9]{9}$/", $contact)) {
    die("Invalid mobile number.");
}

/* Validate City */
if (!preg_match("/^[a-zA-Z ]{2,50}$/", $city)) {
    die("Invalid city.");
}

/* Check Terms */
if (!isset($_POST["terms"])) {
    die("Please accept Terms & Conditions.");
}

/* Insert data into user table */
$sql = "INSERT INTO user 
        (customer_name, contact_number, city)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $name, $contact, $city);

if ($stmt->execute()) {

    echo "<script>
            alert('Registration successful!');
            window.location.href = 'login.php';
          </script>";

} else {

    die("Registration failed: " . $stmt->error);
}

$stmt->close();
$conn->close();

?>