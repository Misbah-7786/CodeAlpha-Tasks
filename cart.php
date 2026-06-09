<?php
session_start();

// 1. Agar Add to Cart ka button dabaya gaya hai
if (isset($_POST['add_to_cart'])) {
    $p_id = $_POST['product_id'];
    $p_name = $_POST['product_name'];
    $p_price = $_POST['product_price'];

    // Agar session mein pehle se cart nahi bani, to nayi array banao
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Product ko session cart mein save karo
    $_SESSION['cart'][] = array(
        'id' => $p_id,
        'name' => $p_name,
        'price' => $p_price
    );
}

// 2. Agar cart khali karne ka button dabaya jaye
if (isset($_GET['action']) && $_GET['action'] == "clear") {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f4f4f4; }
        .cart-container { max-width: 600px; margin: 40px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f8f8; }
        .total { font-weight: bold; font-size: 18px; text-align: right; padding-top: 20px; color: green; }
        .btn { display: inline-block; padding: 10px 15px; background: #ff9900; color: white; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 20px; text-align: center; }
        .btn-clear { background: #d9534f; margin-left: 10px; }
    </style>
</head>
<body>

<div class="cart-container">
    <h2>Shopping Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Item Name</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($_SESSION['cart'] as $item): 
                    $total += $item['price'];
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                        <td>Rs. <?php echo htmlspecialchars($item['price']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="total">Total Price: Rs. <?php echo $total; ?></div>
        
        <div style="text-align: center;">
            <a href="index.php" class="btn">Continue Shopping</a>
            <a href="cart.php?action=clear" class="btn btn-clear">Clear Cart</a>
        </div>
    <?php else: ?>
        <p style="text-align: center; color: #666;">Aapki cart khali hai.</p>
        <div style="text-align: center;">
            <a href="index.php" class="btn">Go Back to Store</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>