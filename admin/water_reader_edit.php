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
$error = '';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: water_reader_list.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $contact = $_POST['contact'] ?? '';
    if ($fullname && $contact) {
        $stmt = $conn->prepare('UPDATE water_reader SET FullName=?, Contact_Number=? WHERE WaterReaderID=?');
        $stmt->bind_param('ssi', $fullname, $contact, $id);
        if ($stmt->execute()) {
            header('Location: water_reader_list.php');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = 'All fields are required!';
    }
}
$stmt = $conn->prepare('SELECT * FROM water_reader WHERE WaterReaderID=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$reader = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Water Reader</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Edit Water Reader</h1>
    <?php if ($error): ?><div style="color:red;"> <?= htmlspecialchars($error) ?> </div><?php endif; ?>
    <form method="post">
        <label>Full Name</label><br>
        <input type="text" name="fullname" value="<?= htmlspecialchars($reader['FullName']) ?>" required><br><br>
        <label>Contact Number</label><br>
        <input type="text" name="contact" value="<?= htmlspecialchars($reader['Contact_Number']) ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
    <a href="water_reader_list.php" style="color:#1E3C65;">Back to List</a>
</div>
</body>
</html>
