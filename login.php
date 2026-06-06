<?php
// Session shuru kar rahe hain taake user ka data yaad rahe
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check kar rahe hain ke ye email database mein hai ya nahi
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        
        // Encrypted password ko check karne ke liye
        if (password_verify($password, $row['password'])) {
            // Login successful, session mein user ki ID aur naam save kar rahe hain
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            
            // Login hone ke baad home page par le jao
            header("Location: home.php");
            exit();
        } else {
            echo "<p style='color: red; text-align: center;'>Galt password! Dobara koshish karein.</p>";
        }
    } else {
        echo "<p style='color: red; text-align: center;'>Ye Email register nahi hai!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mini Social</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 300px; }
        h2 { text-align: center; color: #1877f2; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #1877f2; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: #166fe5; }
        p.link { text-align: center; font-size: 14px; margin-top: 15px; }
        p.link a { color: #1877f2; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login</h2>
    <form action="login.php" method="POST">
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Log In</button>
    </form>
    <p class="link">Account nahi hai? <a href="signup.php">Sign up karein</a></p>
</div>

</body>
</html>