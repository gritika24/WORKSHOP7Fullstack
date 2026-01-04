<?php
require_once "db.php";
session_start();

// 1️⃣ Read theme cookie; default to light mode
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
$bgColor = $theme === 'dark' ? '#111' : '#fff';
$textColor = $theme === 'dark' ? '#fff' : '#000';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = trim($_POST['student_id']);
    $full_name  = trim($_POST['full_name']);
    $password   = trim($_POST['password']);


    // Hash password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // PDO prepared statement
    $sql = "INSERT INTO students (student_id, full_name, password_hash) 
            VALUES (:student_id, :full_name, :password_hash)";
    $stmt = $pdo->prepare($sql);

    $stmt->bindParam(':student_id', $student_id);
    $stmt->bindParam(':full_name', $full_name);
    $stmt->bindParam(':password_hash', $hashed_password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Registration failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body style="background-color: <?php echo $bgColor; ?>; color: <?php echo $textColor; ?>; font-family: Arial, sans-serif;">

<h2>Student Registration</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST" action="">
    <label>Student ID:</label><br>
    <input type="text" name="student_id" required><br><br>

    <label>Full Name:</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register</button>
</form>

<p style="margin-top:20px;">
    <a href="login.php" style="color: <?php echo $textColor; ?>;">Already have an account? Login</a>
</p>

</body>
</html>