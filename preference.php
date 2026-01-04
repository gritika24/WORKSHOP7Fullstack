<?php
session_start();

// Protect the page
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Default theme
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['theme'])) {
    $theme = $_POST['theme'];  // 'light' or 'dark'
    setcookie('theme', $theme, time() + 86400 * 30, "/"); // valid 30 days
    header("Location: preference.php"); // reload to apply cookie immediately
    exit();
}

// Apply CSS based on theme
$bgColor = $theme === 'dark' ? '#111' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Theme Preferences</title>
    <style>
        body {
            background-color: <?php echo $bgColor; ?>;
            color: <?php echo $textColor; ?>;
            font-family: Arial, sans-serif;
        }

        button {
            background-color: lightgrey;
        }
    </style>
</head>
<body>

<h2>Theme Preferences</h2>

<form method="POST">
    <label>
        <input type="radio" name="theme" value="light" <?php echo $theme === 'light' ? 'checked' : ''; ?>>
        Light Mode
    </label><br><br>

    <label>
        <input type="radio" name="theme" value="dark" <?php echo $theme === 'dark' ? 'checked' : ''; ?>>
        Dark Mode
    </label><br><br>

    <button type="submit">Save Preference</button>
</form>

<p style="margin-top:20px;">
    <a href="dashboard.php">Back to Dashboard</a>
</p>

</body>
</html>