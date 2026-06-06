<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

if (isset($_POST['submit_post'])) {
    $caption = mysqli_real_escape_string($conn, $_POST['caption']);
    if (!empty($caption)) {
        $sql = "INSERT INTO posts (user_id, caption) VALUES ('$user_id', '$caption')";
        mysqli_query($conn, $sql);
        header("Location: home.php");
        exit();
    }
}

$posts_query = "SELECT posts.*, users.username FROM posts 
                JOIN users ON posts.user_id = users.id 
                ORDER BY posts.id DESC";
$posts_result = mysqli_query($conn, $posts_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home - Mini Social</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        .navbar { background: white; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .container { max-width: 500px; margin: 30px auto; padding: 0 10px; }
        .post-box { background: white; padding: 15px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        textarea { width: 100%; height: 70px; margin-bottom: 10px; border: 1px solid #ddd; padding: 10px; box-sizing: border-box; border-radius: 6px; resize: none; }
        button { background: #1877f2; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; width: 100%; font-weight: bold; }
        button:hover { background: #166fe5; }
        .post-card { background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .post-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px; }
        .delete-link { color: #f02849; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #f02849; padding: 3px 10px; border-radius: 4px; }
        .delete-link:hover { background: #f02849; color: white; }
        .edit-link { color: #1877f2; text-decoration: none; font-size: 13px; font-weight: bold; border: 1px solid #1877f2; padding: 3px 10px; border-radius: 4px; margin-right: 5px; }
        .edit-link:hover { background: #1877f2; color: white; }
        .nav-link { color: #007bff; text-decoration: none; font-weight: bold; margin-right: 20px; font-size: 15px; }
    </style>
</head>
<body>

<div class="navbar">
        <h2 style="color: #1877f2; margin:0;">Mini Social</h2>
        <div>
            <a href="project.php" class="nav-link" style="text-decoration: none; margin-right: 15px; font-weight: bold;">📋 Project Management</a>
            <a href="meeting.php" class="nav-link" style="color: #17a2b8; text-decoration: none; margin-right: 15px; font-weight: bold;">📹 Video Conference</a>
            Welcome, <b><?php echo $username; ?></b> | <a href="logout.php" style="color: #f02849; text-decoration:none; font-weight:bold;">Logout</a>
        </div>
<div class="container">
    <div class="post-box">
        <form method="POST">
            <textarea name="caption" placeholder="What's on your mind, <?php echo $username; ?>?" required></textarea>
            <button type="submit" name="submit
        _post">Post</button>
        </form>
    </div>

    <h3 style="color: #65676b;">Recent Posts</h3>

    <?php while($row = mysqli_fetch_assoc($posts_result)) { ?>
        <div class="post-card">
            <b style="color: #1c1e21;">@<?php echo $row['username']; ?></b>
            <p style="margin-top: 10px; color: #050505;"><?php echo nl2br(htmlspecialchars($row['caption'])); ?></p>
            
            <div class="post-footer">
                <small style="color:gray;"><?php echo $row['created_at']; ?></small>
                <div>
                    <a href="edit_post.php?id=<?php echo $row['id']; ?>" class="edit-link">Edit</a>
                    <a href="deletepost.php?id=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Kya aap is post ko mitaana chahte hain?')">Delete</a>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

</body>
</html>