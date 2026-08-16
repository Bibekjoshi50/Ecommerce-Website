<?php
session_start();
$cart = $_SESSION["cart"] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Trends</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <nav>
            <div class="logo"><h1>Trends</h1></div>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php">Shop</a></li>
            </ul>
        </nav>

        <div style="padding:40px;">
            <h1>Your Shopping Cart</h1>
            <?php if (empty($cart)): ?>
                <p>Your cart is empty.</p>
            <?php else: ?>
                <?php foreach ($cart as $id => $item): ?>
                    <?php $subtotal = $item["price"] * $item["quantity"]; $total += $subtotal; ?>
                    <div style="background:#fff;padding:15px;margin:15px 0;display:flex;align-items:center;gap:20px;">
                        <?php if ($item["image"]): ?>
                            <img src="<?= htmlspecialchars($item["image"]) ?>" width="90" alt="">
                        <?php endif; ?>
                        <div>
                            <h3><?= htmlspecialchars($item["name"]) ?></h3>
                            <p>Price: $<?= number_format($item["price"], 2) ?></p>
                            <p>Quantity: <?= (int)$item["quantity"] ?></p>
                            <p>Subtotal: $<?= number_format($subtotal, 2) ?></p>
                            <a href="backend/remove_from_cart.php?id=<?= (int)$id ?>">Remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <h2>Total: $<?= number_format($total, 2) ?></h2>
                <button onclick="alert('Checkout backend can be added next.')">Checkout</button>
            <?php endif; ?>

            <br><br>
            <a href="index.php">← Continue Shopping</a>
        </div>
    </div>
</body>
</html>
