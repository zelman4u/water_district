<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

if (!isset($_GET['id'])) {
    header('Location: staff_list.php');
    exit;
}

$id = $_GET['id'];

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$stmt = $conn->prepare('DELETE FROM Staff WHERE Staff_ID = ?');
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    header('Location: staff_list.php?success=Staff member deleted successfully!');
} else {
    header('Location: staff_list.php?error=Error deleting staff member: ' . $stmt->error);
}

$stmt->close();
$conn->close();
?>
