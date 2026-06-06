<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Jab user room name enter karke submit karega
$room_name = "";
if (isset($_POST['start_meeting'])) {
    $room_name = preg_replace('/[^A-Za-z0-9\-]/', '', $_POST['room_name']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task 4 - Real-Time Video Call</title>
    <!-- Jitsi Meet ka official script -->
    <script src="https://meet.jit.si/external_api.js"></script>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; text-align: center; }
        .navbar { background: #17a2b8; padding: 15px 50px; display: flex; justify-content: space-between; color: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .navbar a { color: white; text-decoration: none; font-weight: bold; margin-left: 15px; }
        .container { max-width: 900px; margin: 30px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        input { padding: 10px; width: 60%; margin-right: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; }
        button { background: #17a2b8; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; }
        #meet-container { width: 100%; height: 550px; margin-top: 20px; background: #222; border-radius: 8px; overflow: hidden; }
    </style>
</head>
<body>

<div class="navbar">
    <h2>Real-Time Communication App (Task 4)</h2>
    <div>
        <a href="home.php">Home</a> | 
        <a href="project.php">Projects</a> | 
        <a href="logout.php" style="color: #ffc107;">Logout</a>
    </div>
</div>

<div class="container">
    <h2>📹 Collaborative Video Conferencing & Screen Sharing</h2>
    <p>Welcome, <b><?php echo htmlspecialchars($username); ?></b>! Create or join a meeting room below.</p>
    
    <!-- Meeting Form -->
    <form method="POST" style="margin-bottom: 20px;">
        <input type="text" name="room_name" placeholder="Enter Room Name (e.g., Team-Discussion)" value="<?php echo htmlspecialchars($room_name); ?>" required>
        <button type="submit" name="start_meeting">Join / Start Meeting</button>
    </form>

    <?php if (!empty($room_name)) { ?>
        <h3 style="color: #17a2b8;">Connected to Room: <?php echo htmlspecialchars($room_name); ?></h3>
        <div id="meet-container"></div>

        <script>
            const domain = 'meet.jit.si';
            const options = {
                roomName: 'CodeAlpha-<?php echo $room_name; ?>',
                width: '100%',
                height: '100%',
                parentNode: document.querySelector('#meet-container'),
                userInfo: {
                    displayName: '<?php echo $username; ?>'
                },
                interfaceConfigOverwrite: {
                    TOOLBAR_BUTTONS: [
                        'microphone', 'camera', 'closedcaptions', 'desktop', 'embedmeeting', 'fullscreen',
                        'factions', 'hangup', 'profile', 'chat', 'recording',
                        'livestreaming', 'etherpad', 'sharedvideo', 'settings', 'raisehand',
                        'videoquality', 'filmstrip', 'invite', 'feedback', 'stats', 'shortcuts',
                        'tileview', 'videobackgroundblur', 'download', 'help', 'mute-everyone', 'security'
                    ]
                }
            };
            const api = new JitsiMeetExternalAPI(domain, options);
        </script>
    <?php } else { ?>
        <p style="color: gray; margin-top: 50px;">Please enter a room name above to initiate the real-time collaboration interface.</p>
    <?php } ?>
</div>

</body>
</html>