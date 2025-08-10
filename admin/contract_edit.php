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
    header('Location: contract_list.php');
    exit;
}
$consumers = $conn->query('SELECT ConsumerID, FullName FROM consumer');
$meters = $conn->query('SELECT WaterMeterID FROM water_meter');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consumer_id = $_POST['consumer_id'] ?? '';
    $meter_id = $_POST['meter_id'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    if ($consumer_id && $meter_id && $start_date && $end_date) {
        $stmt = $conn->prepare('UPDATE contracts SET ConsumerID=?, WaterMeterID=?, StartDate=?, EndDate=? WHERE ContractID=?');
        $stmt->bind_param('iissi', $consumer_id, $meter_id, $start_date, $end_date, $id);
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
$stmt = $conn->prepare('SELECT * FROM contracts WHERE ContractID=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$contract = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Contract</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Edit Contract</h1>
    <?php if ($error): ?><div style="color:red;"> <?= htmlspecialchars($error) ?> </div><?php endif; ?>
    <form method="post">
        <label>Consumer</label><br>
        <select name="consumer_id" required>
            <option value="">Select</option>
            <?php foreach ($consumers as $consumer): ?>
                <option value="<?= $consumer['ConsumerID'] ?>" <?= $contract['ConsumerID'] == $consumer['ConsumerID'] ? 'selected' : '' ?>><?= htmlspecialchars($consumer['FullName']) ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Water Meter</label><br>
        <select name="meter_id" required>
            <option value="">Select</option>
            <?php foreach ($meters as $meter): ?>
                <option value="<?= $meter['WaterMeterID'] ?>" <?= $contract['WaterMeterID'] == $meter['WaterMeterID'] ? 'selected' : '' ?>><?= $meter['WaterMeterID'] ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Start Date</label><br>
        <input type="date" name="start_date" value="<?= htmlspecialchars($contract['StartDate']) ?>" required><br><br>
        <label>End Date</label><br>
        <input type="date" name="end_date" value="<?= htmlspecialchars($contract['EndDate']) ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
    <a href="contract_list.php" style="color:#1E3C65;">Back to List</a>
</div>
</body>
</html>
