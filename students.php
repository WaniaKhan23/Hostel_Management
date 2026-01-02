<?php
include 'db/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if(!isset($_SESSION['user']) || $_SESSION['user'] != 'admin'){ 
    header("Location: index.php"); exit; 
}

if(isset($_POST['add'])){
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $password = md5($_POST['password']);

    $check = $conn->query("SELECT * FROM students WHERE email='$email'");
    if($check->num_rows > 0){
        $error = "Student with this email already exists!";
    } else {
        $sql = "INSERT INTO students(name,email,phone,password) VALUES('$name','$email','$phone','$password')";
        if($conn->query($sql)) $success = "Student added successfully!";
        else $error = "Error: " . $conn->error;
    }
}

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    if($conn->query("DELETE FROM students WHERE id=$id")) $success = "Student deleted successfully!";
    else $error = "Error: " . $conn->error;
}

$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Manage Students</h2>
    <div class="header-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <h3>Add Student</h3>
    <form method="post">
        Name: <input type="text" name="name" required>
        Email: <input type="email" name="email" required>
        Phone: <input type="text" name="phone">
        Password: <input type="password" name="password" required>
        <input type="submit" name="add" value="Add Student">
    </form>

    <h3>Students List</h3>
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Action</th>
        </tr>
        <?php while($row = $students->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
