<?php
session_start();
include "db.php";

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Mini Social</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .nav-links a {
            text-decoration: none;
            margin-right: 15px;
            font-weight: bold;
            color: #1877f2;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .post-box {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .post-box textarea {
            width: 95%;
            height: 60px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            resize: none;
            font-family: inherit;
        }
        .post-box button {
            background-color: #1877f2;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
            width: 100%;
        }
        .recent-title {
            color: #65676b;
            margin-bottom: 15px;
        }
        .post-card {
            background-color: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        .post-card b {
            color: #1c1e21;
        }
        .post-card p {
            margin-top: 10px;
            color: #050505;
        }
        .post-footer {
            margin-top: 12px;
            font-size: 13px;
            color: gray;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .post-footer a {
            text-decoration: none;
            margin-left: 10px;
            font-weight: bold;
        }
        .edit-btn { color: #1877f2; }
        .delete-btn { color: #f02849; }
    </style>
</head>
<body>

    <div class="navbar">
        <div style="display: flex; align-items: center;">
            <h2 style="color: #1877f2; margin: 0; margin-right: 20px;">Mini Social</h2>
            <a href="logout.php" style="color: #f02849; text-decoration: none; font-weight: bold; background: #ffebee; padding: 5px 10px; border-radius: 5px;">Logout</a>
        </div>
        <div class="nav-links">
            <a href="project.php">Project Management</a>
            <a href="meeting.php">Video Conference</a>
            <span style="margin-left: 10px;">Welcome, <b><?php echo $username; ?></b></span>
        </div>
    </div>

    <div class="container">
        
        <div class="post-box">
            <form method="POST">
                <textarea name="caption" placeholder="What's on your mind, <?php echo $username; ?>?" required></textarea>
                <button type="submit" name="submit_post">Post</button>
            </form>
        </div>

        <h3 class="recent-title">Recent Posts</h3>

        <?php while($row = mysqli_fetch_assoc($posts_result)) { ?>
            <div class="post-card">
                <b>@<?php echo $row['username']; ?></b>
                <p><?php echo $row['caption']; ?></p>
                
                <div class="post-footer">
                    <span><?php echo $row['created_at'] ?? date("Y-m-d H:i:s"); ?></span>
                    <div>
                        <a href="editpost.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                        <a href="deletepost.php?id=<?php echo $row['id']; ?>" class="delete-btn">Delete</a>
                    </div>
                </div>
            </div>
        <?php } ?>

    </div>

</body>
</html>