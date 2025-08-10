<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }
$error = '';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: meter_reading_list.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch current reading
$stmt = $conn->prepare('SELECT mr.*, wm.WaterMeter_ID, c.Full_Name as Consumer_Name, mrd.Full_Name as MeterReader_Name, s.Full_Name as Staff_Name FROM Meter_Reading mr LEFT JOIN Water_Meter wm ON mr.WaterMeter_ID = wm.WaterMeter_ID LEFT JOIN Consumer c ON wm.Consumer_ID = c.Consumer_ID LEFT JOIN Meter_Reader mrd ON mr.MeterReader_ID = mrd.MeterReader_ID LEFT JOIN Staff s ON mr.Staff_ID = s.Staff_ID WHERE mr.Reading_ID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$reading = $result->fetch_assoc();
$stmt->close();

if (!$reading) {
    $conn->close();
    header('Location: meter_reading_list.php?error=Meter reading not found');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('DELETE FROM Meter_Reading WHERE Reading_ID = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header('Location: meter_reading_list.php?success=Meter reading deleted successfully!');
        exit;
    } else {
        $error = 'Error: ' . $stmt->error;
        $stmt->close();
    }
}

$page_title = 'Delete Meter Reading';
$page_icon = 'fas fa-chart-line';
$page_subtitle = 'Delete meter reading';
include 'includes/header.php';
?>
<div class="container fade-in">
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-chart-line"></i> Delete Meter Reading
            </div>
            <div class="header-actions">
                <a href="meter_reading_list.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <h1>Delete Meter Reading</h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Consumer</label>
            <input type="text" value="<?= htmlspecialchars($reading['Consumer_Name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-tachometer-alt"></i> Water Meter</label>
            <input type="text" value="#<?= htmlspecialchars($reading['WaterMeter_ID']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-user-cog"></i> Meter Reader</label>
            <input type="text" value="<?= htmlspecialchars($reading['MeterReader_Name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-user-tie"></i> Staff</label>
            <input type="text" value="<?= htmlspecialchars($reading['Staff_Name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-calendar"></i> Reading Date</label>
            <input type="text" value="<?= htmlspecialchars($reading['Reading_Date']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-chart-line"></i> Reading Value</label>
            <input type="text" value="<?= htmlspecialchars($reading['Reading_Value']) ?>" disabled>
        </div>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Are you sure you want to delete this meter reading? This action cannot be undone.
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Meter Reading
            </button>
            <a href="meter_reading_list.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?>