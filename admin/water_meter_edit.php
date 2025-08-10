<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }
$error = '';
$success = '';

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

$status = $meter['Status'];
$installation_date = $meter['Installation_Date'];
$consumer_name = $meter['Full_Name'] . ' - ' . $meter['Address'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    $installation_date = $_POST['installation_date'] ?? '';
    if ($status) {
        $stmt = $conn->prepare('UPDATE Water_Meter SET Status = ?, Installation_Date = ? WHERE WaterMeter_ID = ?');
        $stmt->bind_param('ssi', $status, $installation_date, $id);
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header('Location: water_meter_list.php?success=Water meter updated successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
    } else {
        $error = 'Status is required!';
    }
}

$page_title = 'Edit Water Meter';
$page_icon = 'fas fa-tachometer-alt';
$page_subtitle = 'Edit water meter details';
include 'includes/header.php';
?>
<div class="container fade-in">
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-tachometer-alt"></i> Edit Water Meter
            </div>
            <div class="header-actions">
                <a href="water_meter_list.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <h1>Edit Water Meter</h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <form method="post" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label>
                <i class="fas fa-user"></i> Consumer
            </label>
            <input type="text" value="<?= htmlspecialchars($consumer_name) ?>" disabled>
        </div>
        <div class="form-group">
            <label for="status">
                <i class="fas fa-info-circle"></i> Status
            </label>
            <select id="status" name="status" required>
                <option value="">Select Status</option>
                <option value="Active" <?= ($status === 'Active') ? 'selected' : '' ?>>Active</option>
                <option value="Inactive" <?= ($status === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                <option value="Maintenance" <?= ($status === 'Maintenance') ? 'selected' : '' ?>>Maintenance</option>
            </select>
        </div>
        <div class="form-group">
            <label for="installation_date">
                <i class="fas fa-calendar"></i> Installation Date
            </label>
            <input type="date" id="installation_date" name="installation_date" value="<?= htmlspecialchars($installation_date ?? '') ?>">
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Changes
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