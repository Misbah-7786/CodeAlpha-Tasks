<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// 1. Naya Project Create karne ka logic
if (isset($_POST['add_project'])) {
    $p_name = mysqli_real_escape_string($conn, $_POST['project_name']);
    if (!empty($p_name)) {
        mysqli_query($conn, "INSERT INTO projects (project_name) VALUES ('$p_name')");
        header("Location: project.php");
        exit();
    }
}

// 2. Naya Task Add karne ka logic
if (isset($_POST['add_task'])) {
    $p_id = $_POST['project_id'];
    $t_title = mysqli_real_escape_string($conn, $_POST['task_title']);
    $assign = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    
    if (!empty($t_title)) {
        mysqli_query($conn, "INSERT INTO tasks (project_id, task_title, assigned_to) VALUES ('$p_id', '$t_title', '$assign')");
        header("Location: project.php");
        exit();
    }
}

// 3. Naya Comment Post karne ka logic
if (isset($_POST['add_comment'])) {
    $t_id = $_POST['task_id'];
    $c_text = mysqli_real_escape_string($conn, $_POST['comment_text']);
    
    if (!empty($c_text)) {
        mysqli_query($conn, "INSERT INTO task_comments (task_id, username, comment_text) VALUES ('$t_id', '$username', '$c_text')");
        header("Location: project.php");
        exit();
    }
}

$projects_res = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project Management Tool</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .navbar { background: #007bff; padding: 15px 50px; display: flex; justify-content: space-between; color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar a { color: white; text-decoration: none; font-weight: bold; margin-left: 15px; }
        .container { max-width: 800px; margin: 30px auto; padding: 0 10px; }
        .form-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 25px; }
        input, select { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .project-card { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); border-left: 5px solid #007bff; text-align: left; }
        .task-item { background: #f8f9fa; padding: 15px; margin-top: 15px; border-radius: 8px; border: 1px solid #eee; text-align: left; }
        .task-header { display: flex; justify-content: space-between; font-weight: bold; color: #333; }
        .badge { background: #ffc107; color: #212529; padding: 3px 8px; border-radius: 3px; font-size: 12px; font-weight: bold; }
        .comments-section { margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ccc; background: #fff; padding: 8px; border-radius: 5px; }
        .comment-box { font-size: 13px; color: #555; background: #f1f1f1; padding: 5px 8px; border-radius: 4px; margin-bottom: 5px; }
        .comment-input { width: 70%; padding: 5px; font-size: 13px; border: 1px solid #ccc; border-radius: 4px; }
        .comment-btn { padding: 5px 12px; font-size: 13px; background: #17a2b8; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Project Space (Task 3)</h2>
    <div>
        <a href="home.php">Back to Social App</a> | 
        <a href="logout.php" style="color: #ffc107;">Logout</a>
    </div>
</div>

<div class="container">
    <div class="form-box">
        <h3>+ Create New Project</h3>
        <form method="POST">
            <input type="text" name="project_name" placeholder="Enter Project Name (e.g., School System)" required>
            <button type="submit" name="add_project">Create Project</button>
        </form>
    </div>

    <h2>Your Projects & Tasks</h2>
    
    <?php if (mysqli_num_rows($projects_res) > 0) {
        while ($project = mysqli_fetch_assoc($projects_res)) { 
            $p_id = $project['id'];
            ?>
            <div class="project-card">
                <h3 style="margin-top:0; color:#007bff;">📁 <?php echo htmlspecialchars($project['project_name']); ?></h3>
                
                <form method="POST" style="background:#f9f9f9; padding:10px; border-radius:5px; margin-bottom:15px;">
                    <input type="hidden" name="project_id" value="<?php echo $p_id; ?>">
                    <input type="text" name="task_title" placeholder="Task Title" required style="width:50%; margin-bottom:0; display:inline-block;">
                    <input type="text" name="assigned_to" placeholder="Assign to" required style="width:25%; margin-bottom:0; display:inline-block;">
                    <button type="submit" name="add_task" style="padding:9px 12px;">Add Task</button>
                </form>

                <h4>Tasks:</h4>
                <?php
                $tasks_res = mysqli_query($conn, "SELECT * FROM tasks WHERE project_id='$p_id' ORDER BY id DESC");
                if (mysqli_num_rows($tasks_res) > 0) {
                    while ($task = mysqli_fetch_assoc($tasks_res)) {
                        $t_id = $task['id'];
                        ?>
                        <div class="task-item">
                            <div class="task-header">
                                <span>📌 <?php echo htmlspecialchars($task['task_title']); ?> <span style="font-weight:normal; font-size:14px; color:gray;">(To: <?php echo htmlspecialchars($task['assigned_to']); ?>)</span></span>
                                <span class="badge"><?php echo $task['status']; ?></span>
                            </div>
                            
                            <div class="comments-section">
                                <h6>Discussions / Comments:</h6>
                                <?php
                                $comments_res = mysqli_query($conn, "SELECT * FROM task_comments WHERE task_id='$t_id' ORDER BY id ASC");
                                while ($comment = mysqli_fetch_assoc($comments_res)) {
                                    echo "<div class='comment-box'>";
                                    echo "<b>@" . htmlspecialchars($comment['username']) . ":</b> " . htmlspecialchars($comment['comment_text']);
                                    echo "</div>";
                                }
                                ?>
                                <form method="POST" style="margin-top:8px;">
                                    <input type="hidden" name="task_id" value="<?php echo $t_id; ?>">
                                    <input type="text" name="comment_text" placeholder="Write a comment..." required class="comment-input">
                                    <button type="submit" name="add_comment" class="comment-btn">Reply</button>
                                </form>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p style='color:gray; font-size:14px;'>No tasks added yet.</p>";
                }
                ?>
            </div>
        <?php } 
    } else {
        echo "<p>No projects found. Create one above!</p>";
    } ?>
</div>

</body>
</html>