<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }
$error = '';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: water_meter_list.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch current meter data
$stmt = $conn->prepare('SELECT wm.*, c.Full_Name, c.Address FROM Water_Meter wm LEFT JOIN Consumer c ON wm.Consumer_ID = c.Consumer_ID WHERE wm.WaterMeter_ID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$meter = $result->fetch_assoc();
$stmt->close();

if (!$meter) {
    $conn->close();
    header('Location: water_meter_list.php?error=Water meter not found');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('DELETE FROM Water_Meter WHERE WaterMeter_ID = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header('Location: water_meter_list.php?success=Water meter deleted successfully!');
        exit;
    } else {
        $error = 'Error: ' . $stmt->error;
        $stmt->close();
    }
}

$page_title = 'Delete Water Meter';
$page_icon = 'fas fa-tachometer-alt';
$page_subtitle = 'Delete water meter';
include 'includes/header.php';
?>
<div class="container fade-in">
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-tachometer-alt"></i> Delete Water Meter
            </div>
            <div class="header-actions">
                <a href="water_meter_list.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <h1>Delete Water Meter</h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label>
                <i class="fas fa-user"></i> Consumer
            </label>
            <input type="text" value="<?= htmlspecialchars($meter['Full_Name'] . ' - ' . $meter['Address']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>
                <i class="fas fa-toggle-on"></i> Status
            </label>
            <input type="text" value="<?= htmlspecialchars($meter['Status']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>
                <i class="fas fa-calendar"></i> Installation Date
            </label>
            <input type="text" value="<?= htmlspecialchars($meter['Installation_Date']) ?>" disabled>
        </div>
        <div class="form-group">
            <label>
                <i class="fas fa-clock"></i> Created At
            </label>
            <input type="text" value="<?= htmlspecialchars($meter['Created_At']) ?>" disabled>
        </div>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Are you sure you want to delete this water meter? This action cannot be undone.
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Water Meter
            </button>
            <a href="water_meter_list.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?>