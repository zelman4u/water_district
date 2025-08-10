<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $contact = $_POST['contact'] ?? '';
    if ($fullname && $contact) {
        $conn = new mysqli('localhost', 'root', '', 'water_district');
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }
        $stmt = $conn->prepare('INSERT INTO water_reader (FullName, Contact_Number) VALUES (?, ?)');
        $stmt->bind_param('ss', $fullname, $contact);
        if ($stmt->execute()) {
            header('Location: water_reader_list.php');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = 'All fields are required!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Water Reader</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Add Water Reader</h1>
    <?php if ($error): ?><div style="color:red;"> <?= htmlspecialchars($error) ?> </div><?php endif; ?>
    <form method="post">
        <label>Full Name</label><br>
        <input type="text" name="fullname" required><br><br>
        <label>Contact Number</label><br>
        <input type="text" name="contact" required><br><br>
        <button type="submit">Add</button>
    </form>
    <a href="water_reader_list.php" style="color:#1E3C65;">Back to List</a>
</div>
</body>
</html>
