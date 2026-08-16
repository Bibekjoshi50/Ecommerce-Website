<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$email = trim($_POST["email"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

$stmt = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
$stmt->bind_param("s", $email);

if ($stmt->execute()) {
    echo "You have successfully subscribed to our newsletter.";
} else {
    // Duplicate emails are prevented by the database UNIQUE constraint.
    echo "This email may already be subscribed.";
}

$stmt->close();
$conn->close();
?>
