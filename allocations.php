<?php
include 'db/config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);

if(!isset($_SESSION['user']) || $_SESSION['user'] != 'admin'){ 
    header("Location: index.php"); exit; 
}

if(isset($_POST['allocate'])){
    $student_id = intval($_POST['student_id']);
    $room_id = intval($_POST['room_id']);

    $check = $conn->query("SELECT * FROM allocations WHERE student_id='$student_id'");
    if($check->num_rows > 0){
        if($conn->query("UPDATE allocations SET room_id='$room_id' WHERE student_id='$student_id'")) $success="Allocation updated!";
        else $error="Error: ".$conn->error;
    } else {
        if($conn->query("INSERT INTO allocations(student_id, room_id) VALUES('$student_id','$room_id')")) $success="Room allocated!";
        else $error="Error: ".$conn->error;
    }
}

if(isset($_GET['deallocate'])){
    $id = intval($_GET['deallocate']);
    if($conn->query("DELETE FROM allocations WHERE id=$id")) $success="Deallocated successfully!";
    else $error="Error: ".$conn->error;
}

$students = $conn->query("SELECT * FROM students ORDER BY name ASC");
$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number ASC");
$allocations = $conn->query("SELECT a.id,s.name AS student_name,r.room_number AS room_number
                             FROM allocations a
                             JOIN students s ON a.student_id=s.id
                             JOIN rooms r ON a.room_id=r.id ORDER BY a.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Allocations</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Manage Allocations</h2>
    <div class="header-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <h3>Allocate / Update Room</h3>
    <form method="post">
        Student:
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while($s = $students->fetch_assoc()){ ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php } ?>
        </select>

        Room:
        <select name="room_id" required>
            <option value="">Select Room</option>
            <?php while($r = $rooms->fetch_assoc()){ ?>
                <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['room_number']) ?></option>
            <?php } ?>
        </select>

        <input type="submit" name="allocate" value="Allocate / Update">
    </form>

    <h3>Current Allocations</h3>
    <table>
        <tr><th>ID</th><th>Student</th><th>Room</th><th>Action</th></tr>
        <?php while($row = $allocations->fetch_assoc()){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['student_name']) ?></td>
            <td><?= htmlspecialchars($row['room_number']) ?></td>
            <td><a href="?deallocate=<?= $row['id'] ?>" onclick="return confirm('Deallocate?')">Deallocate</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
