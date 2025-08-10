<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

// Get meter reader ID from URL
$id = $_GET['id'] ?? '';

if (!$id) {
    header('Location: meter_reader_list.php?error=Invalid meter reader ID');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Check if meter reader exists
$stmt = $conn->prepare('SELECT * FROM Meter_Reader WHERE MeterReader_ID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: meter_reader_list.php?error=Meter reader not found');
    exit;
}

$stmt->close();

// Delete the meter reader
$stmt = $conn->prepare('DELETE FROM Meter_Reader WHERE MeterReader_ID = ?');
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    // Redirect to list page with success message
    header('Location: meter_reader_list.php?success=Meter reader deleted successfully!');
    exit;
} else {
    // Redirect to list page with error message
    header('Location: meter_reader_list.php?error=Error deleting meter reader: ' . $stmt->error);
    exit;
}

$stmt->close();
$conn->close();
?> 