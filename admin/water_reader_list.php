<?php
session_start();
// Removed session and login redirect code
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$result = $conn->query('SELECT * FROM water_reader');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Water Readers</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Water Readers</h1>
    <a href="water_reader_add.php" style="color:#1E3C65;">Add Water Reader</a>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;margin-top:20px;">
        <tr style="background:#1E3C65;color:#fff;">
            <th>ID</th><th>Full Name</th><th>Contact Number</th><th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['WaterReaderID'] ?></td>
            <td><?= htmlspecialchars($row['FullName']) ?></td>
            <td><?= htmlspecialchars($row['Contact_Number']) ?></td>
            <td>
                <a href="water_reader_edit.php?id=<?= $row['WaterReaderID'] ?>">Edit</a> |
                <a href="water_reader_delete.php?id=<?= $row['WaterReaderID'] ?>" onclick="return confirm('Delete this water reader?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php" style="color:#1E3C65;">Back to Dashboard</a>
</div>
</body>
</html>
<?php $conn->close(); ?>
