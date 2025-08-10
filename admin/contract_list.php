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
$result = $conn->query('SELECT contracts.*, consumer.FullName as ConsumerName, water_meter.WaterMeterID FROM contracts LEFT JOIN consumer ON contracts.ConsumerID = consumer.ConsumerID LEFT JOIN water_meter ON contracts.WaterMeterID = water_meter.WaterMeterID');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contracts</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Contracts</h1>
    <a href="contract_add.php" style="color:#1E3C65;">Add Contract</a>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%;margin-top:20px;">
        <tr style="background:#1E3C65;color:#fff;">
            <th>ID</th><th>Consumer</th><th>Water Meter</th><th>Start Date</th><th>End Date</th><th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['ContractID'] ?></td>
            <td><?= htmlspecialchars($row['ConsumerName']) ?></td>
            <td><?= htmlspecialchars($row['WaterMeterID']) ?></td>
            <td><?= htmlspecialchars($row['StartDate']) ?></td>
            <td><?= htmlspecialchars($row['EndDate']) ?></td>
            <td>
                <a href="contract_edit.php?id=<?= $row['ContractID'] ?>">Edit</a> |
                <a href="contract_delete.php?id=<?= $row['ContractID'] ?>" onclick="return confirm('Delete this contract?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <a href="index.php" style="color:#1E3C65;">Back to Dashboard</a>
</div>
</body>
</html>
<?php $conn->close(); ?>
