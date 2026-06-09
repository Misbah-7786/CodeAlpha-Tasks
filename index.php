<?php
// 1. Database connection settings
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stationery db"; // Aapka asli database naam jo phpMyAdmin mein hai

// Connection banana
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Connection check karna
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
        body { 
            font-family: Arial, sans-serif; 
            margin: 0; 
            padding: 0; 
            background-color: #f4f4f4;
        }
        .header { 
            background: #333; 
            color: white; 
            text-align: center; 
            padding: 20px; 
        }
        .product-container { 
            display: flex; 
            gap: 20px; 
            justify-content: center; 
            padding: 40px; 
            flex-wrap: wrap;
        }
        .product-card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
            text-align: center; 
            width: 200px;
        }
        .product-price { 
            color: green; 
            font-weight: bold; 
            margin: 10px 0;
        }
        .btn-cart { 
            background: #ff9900; 
            color: white; 
            border: none; 
            padding: 10px; 
            width: 100%; 
            border-radius: 4px; 
            cursor: pointer; 
            font-weight: bold;
        }
        .btn-cart:hover {
            background: #e68a00;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Welcome to My Stationery Store</h1>
    </div>

    <div class="product-container">
        <?php
        // Check karna ke database mein products hain ya nahi
        if ($result && mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="product-card">
                    <h3><?php echo $row['name']; ?></h3>
                    <p class="product-price">Rs. <?php echo $row['price']; ?></p>
                    
                    <form method="POST" action="cart.php">
                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                        <input type="hidden" name="product_name" value="<?php echo $row['name']; ?>">
                        <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                        <button type="submit" name="add_to_cart" class="btn-cart">Add to Cart</button>
                    </form>
                </div>
                <?php
            }
        } else {
            echo "<p>Koi product nahi mila. Pehle database mein products add karein.</p>";
        }
        ?>
    </div>

</body>
</html>