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
$result = $conn->query('SELECT r.*, c.FullName as ConsumerName, b.BillID FROM reviews r LEFT JOIN consumer c ON r.ConsumerID = c.ConsumerID LEFT JOIN bill b ON r.BillID = b.BillID');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Reviews</h1>
    <a href="review_add.php" style="color:#1E3C65;">Add Review</a>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;margin-top:20px;">
        <tr style="background:#1E3C65;color:#fff;">
            <th>ID</th><th>Consumer</th><th>Bill</th><th>Review</th><th>Date</th><th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['ReviewID'] ?></td>
            <td><?= htmlspecialchars($row['ConsumerName']) ?></td>
            <td><?= htmlspecialchars($row['BillID']) ?></td>
            <td><?= htmlspecialchars($row['ReviewText']) ?></td>
            <td><?= htmlspecialchars($row['ReviewDate']) ?></td>
            <td>
                <a href="review_edit.php?id=<?= $row['ReviewID'] ?>">Edit</a> |
                <a href="review_delete.php?id=<?= $row['ReviewID'] ?>" onclick="return confirm('Delete this review?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php" style="color:#1E3C65;">Back to Dashboard</a>
</div>
</body>
</html>
<?php $conn->close(); ?>
