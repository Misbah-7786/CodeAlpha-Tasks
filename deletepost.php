<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $post_id = $_GET['id'];
    
    // Database se post delete karne ki query
    $sql = "DELETE FROM posts WHERE id = '$post_id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: home.php");
        exit();
    } else {
        echo "Post delete nahi ho saki!";
    }
}
?>