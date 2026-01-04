<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit;
}

// Read theme cookie
$theme = $_COOKIE['theme'] ?? 'light';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>

    <style>
        body {
            background-color: <?php echo ($theme == 'dark') ? 'black' : 'white'; ?>;
            color: <?php echo ($theme == 'dark') ? 'white' : 'black'; ?>;
        }
    </style>
</head>
<body>

    <h1>Welcome <?php echo $_SESSION['username']; ?></h1>

    <nav>
        <ul>
            <li><a href="dashboard.php">Home</a></li>
            <li><a href="preference.php">Change Theme</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>

    <p>Current Theme: <?php echo $theme; ?></p>

</body>
</html>
