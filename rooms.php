<?php
include 'db/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if(!isset($_SESSION['user']) || $_SESSION['user'] != 'admin'){ 
    header("Location: index.php"); exit; 
}

if(isset($_POST['add'])){
    $room_number = $conn->real_escape_string($_POST['room_number']);
    $capacity = intval($_POST['capacity']);

    $check = $conn->query("SELECT * FROM rooms WHERE room_number='$room_number'");
    if($check->num_rows > 0) $error = "Room number already exists!";
    else {
        if($conn->query("INSERT INTO rooms(room_number,capacity) VALUES('$room_number','$capacity')")) $success = "Room added successfully!";
        else $error = "Error: " . $conn->error;
    }
}

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    if($conn->query("DELETE FROM rooms WHERE id=$id")) $success = "Room deleted successfully!";
    else $error = "Error: " . $conn->error;
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Rooms</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Manage Rooms</h2>
    <div class="header-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <h3>Add Room</h3>
    <form method="post">
        Room Number: <input type="text" name="room_number" required>
        Capacity: <input type="number" name="capacity" value="1" required>
        <input type="submit" name="add" value="Add Room">
    </form>

    <h3>Rooms List</h3>
    <table>
        <tr><th>ID</th><th>Room Number</th><th>Capacity</th><th>Action</th></tr>
        <?php while($row = $rooms->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['room_number']) ?></td>
            <td><?= $row['capacity'] ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this room?')">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
