<?php
include 'db/config.php';
if(!isset($_SESSION['user'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Welcome, <?= ucfirst($_SESSION['user']) ?></h1>
    <div class="header-links">
        <a href="logout.php">Logout</a>
        <?php if($_SESSION['user']=='admin'){ ?>
            <a href="students.php">Manage Students</a>
            <a href="rooms.php">Manage Rooms</a>
            <a href="allocations.php">Manage Allocations</a>
        <?php } ?>
    </div>

    <?php if($_SESSION['user']=='student'): 
        $id = $_SESSION['student_id'];
        $student = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();
        $allocation = $conn->query("SELECT r.room_number FROM allocations a JOIN rooms r ON a.room_id=r.id WHERE a.student_id=$id");
        $room = ($allocation->num_rows > 0) ? $allocation->fetch_assoc()['room_number'] : "Not allocated";
    ?>
        <h2>Your Profile</h2>
        <p>Name: <?= htmlspecialchars($student['name']) ?></p>
        <p>Email: <?= htmlspecialchars($student['email']) ?></p>
        <p>Allocated Room: <?= htmlspecialchars($room) ?></p>
    <?php endif; ?>
</div>
</body>
</html>
