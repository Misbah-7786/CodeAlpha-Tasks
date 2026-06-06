<?php
// Database ke sath connection banana
$conn = mysqli_connect("localhost", "root", "", "stationery db");

// Agar connection failed ho jaye toh error bataye
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Database se products mangwana
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Simple E-commerce Store</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .header { background: #333; color: white; padding: 15px; text-align: center; }
        .product-container { display: flex; gap: 20px; margin-top: 20px; justify-content: center; }
        .product-card { background: white; padding: 15px; border: 1px solid #ddd; width: 200px; text-align: center; border-radius: 5px; }
        .product-price { color: green; font-weight: bold; }
        .btn-cart { background: #ff9900; color: white; border: none; padding: 10px; cursor: pointer; margin-top: 10px; width: 100%; border-radius: 3px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Welcome to My Stationery Store</h1>
    </div>

    <div class="product-container">
 <?php
// Database se products nikal kar dikhane ke liye
if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
?>
        <div class="product-card">
            <h3><?php echo $row['name']; ?></h3>
            <p class="product-price">Rs. <?php echo $row['price']; ?></p>
            <button class="btn-cart">Add to Cart</button>
        </div>
<?php 
    }
} else {
    echo "<p>Koi product nahi mila.</p>";
}
?>