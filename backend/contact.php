<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$firstName = trim($_POST["first_name"] ?? "");
$lastName  = trim($_POST["last_name"] ?? "");
$email     = trim($_POST["email"] ?? "");
$phone     = trim($_POST["phone"] ?? "");
$address   = trim($_POST["address"] ?? "");

if ($firstName === "" || $lastName === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter valid contact information.");
}

$stmt = $conn->prepare(
    "INSERT INTO contacts (first_name, last_name, email, phone, address)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->bind_param("sssss", $firstName, $lastName, $email, $phone, $address);

if ($stmt->execute()) {
    echo "Thank you! Your message has been submitted.";
} else {
    echo "Something went wrong. Please try again.";
}

$stmt->close();
$conn->close();
?>
