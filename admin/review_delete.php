<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$id = $_GET['id'] ?? '';
if ($id) {
    $stmt = $conn->prepare('DELETE FROM reviews WHERE ReviewID=?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
header('Location: review_list.php');
exit;
