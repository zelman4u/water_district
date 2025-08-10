<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
$error = '';
$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$consumers = $conn->query('SELECT ConsumerID, FullName FROM consumer');
$meters = $conn->query('SELECT WaterMeterID FROM water_meter');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consumer_id = $_POST['consumer_id'] ?? '';
    $meter_id = $_POST['meter_id'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    if ($consumer_id && $meter_id && $start_date && $end_date) {
        $stmt = $conn->prepare('INSERT INTO contracts (ConsumerID, WaterMeterID, StartDate, EndDate) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('iiss', $consumer_id, $meter_id, $start_date, $end_date);
        if ($stmt->execute()) {
            header('Location: contract_list.php');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = 'All fields are required!';
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Contract</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Add Contract</h1>
    <?php if ($error): ?><div style="color:red;"> <?= htmlspecialchars($error) ?> </div><?php endif; ?>
    <form method="post">
        <label>Consumer</label><br>
        <select name="consumer_id" required>
            <option value="">Select</option>
            <?php foreach ($consumers as $consumer): ?>
                <option value="<?= $consumer['ConsumerID'] ?>"><?= htmlspecialchars($consumer['FullName']) ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Water Meter</label><br>
        <select name="meter_id" required>
            <option value="">Select</option>
            <?php foreach ($meters as $meter): ?>
                <option value="<?= $meter['WaterMeterID'] ?>"><?= $meter['WaterMeterID'] ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Start Date</label><br>
        <input type="date" name="start_date" required><br><br>
        <label>End Date</label><br>
        <input type="date" name="end_date" required><br><br>
        <button type="submit">Add</button>
    </form>
    <a href="contract_list.php" style="color:#1E3C65;">Back to List</a>
</div>
</body>
</html>
