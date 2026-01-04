<?php
session_start();

// 1. Check if logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// 2. Read theme cookie; default to "light mode"
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// 3. Apply CSS based on theme
$bgColor = $theme === 'dark' ? '#111' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';

// 4. Handle logout
if (isset($_POST['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $textColor; ?>;
            font-family: Arial, sans-serif;
        }
        nav a {
            margin-right: 15px;
        }

        button{
            background-color: lightgrey;
            border-radius: 10px;
            padding: 8px;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($_SESSION['student_name']); ?>!</h2>

<nav>
    <a href="register.php">Register New Student</a>
    <a href="preference.php">Theme Preferences</a>
</nav>

<form method="POST" style="margin-top:20px;">
    <button type="submit" name="logout">Log out</button>
</form>

</body>
</html>