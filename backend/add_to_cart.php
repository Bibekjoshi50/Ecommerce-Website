<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request.");
}

$id    = (int)($_POST["product_id"] ?? 0);
$name  = trim($_POST["name"] ?? "");
$price = (float)($_POST["price"] ?? 0);
$image = trim($_POST["image"] ?? "");

if ($id <= 0 || $name === "" || $price < 0) {
    exit("Invalid product.");
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (isset($_SESSION["cart"][$id])) {
    $_SESSION["cart"][$id]["quantity"]++;
} else {
    $_SESSION["cart"][$id] = [
        "name" => $name,
        "price" => $price,
        "image" => $image,
        "quantity" => 1
    ];
}

header("Location: ../cart.php");
exit;
?>
