<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "mini social db";

// Database se connection jodne ke liye
$conn = mysqli_connect($host, $user, $pass, $db_name);

// Agar connection nahi juda to error show kare
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>