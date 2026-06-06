<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. Pehle purani post ka data nikaalna
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM posts WHERE id='$id'");
    $post = mysqli_fetch_assoc($result);
}

// 2. Jab user "Update" button dabaye to data save karna
if (isset($_POST['update'])) {
    $new_caption = mysqli_real_escape_string($conn, $_POST['caption']);
    $post_id = $_POST['post_id'];
    
    mysqli_query($conn, "UPDATE posts SET caption='$new_caption' WHERE id='$post_id'");
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .edit-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); width: 400px; }
        textarea { width: 100%; height: 100px; padding: 10px; box-sizing: border-box; border-radius: 5px; border: 1px solid #ccc; }
        button { background: #1877f2; color: white; border: none; padding: 10px; width: 100%; margin-top: 10px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .cancel-link { display: block; text-align: center; margin-top: 10px; color: gray; text-decoration: none; }
    </style>
</head>
<body>
    <div class="edit-box">
        <h3>Edit Your Post</h3>
        <form method="POST">
            <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
            <textarea name="caption" required><?php echo $post['caption']; ?></textarea>
            <button type="submit" name="update">Update Post</button>
            <a href="home.php" class="cancel-link">Cancel</a>
        </form>
    </div>
</body>
</html>