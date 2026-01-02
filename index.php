<?php
include 'db/config.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $adminCheck = $conn->query("SELECT * FROM admin WHERE username='$username' AND password='$password'");
    if($adminCheck->num_rows > 0){
        $_SESSION['user'] = 'admin';
        header("Location: dashboard.php");
        exit;
    }

    $studentCheck = $conn->query("SELECT * FROM students WHERE email='$username' AND password='$password'");
    if($studentCheck->num_rows > 0){
        $_SESSION['user'] = 'student';
        $_SESSION['student_id'] = $studentCheck->fetch_assoc()['id'];
        header("Location: dashboard.php");
        exit;
    }

    $error = "Invalid username or password!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Hostel Management System Login</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        Username / Email: <input type="text" name="username" required>
        Password: <input type="password" name="password" required>
        <input type="submit" name="login" value="Login">
    </form>
</div>
</body>
</html>
