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
    header('Location: meter_reading_list.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch dropdown data
$meters = $conn->query('SELECT wm.WaterMeter_ID, c.Full_Name FROM Water_Meter wm LEFT JOIN Consumer c ON wm.Consumer_ID = c.Consumer_ID ORDER BY c.Full_Name');
$readers = $conn->query('SELECT MeterReader_ID, Full_Name FROM Meter_Reader ORDER BY Full_Name');
$staffs = $conn->query('SELECT Staff_ID, Full_Name FROM Staff ORDER BY Full_Name');

// Fetch current reading
$stmt = $conn->prepare('SELECT * FROM Meter_Reading WHERE Reading_ID = ?');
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

$water_meter_id = $reading['WaterMeter_ID'];
$meter_reader_id = $reading['MeterReader_ID'];
$staff_id = $reading['Staff_ID'];
$reading_date = $reading['Reading_Date'];
$reading_value = $reading['Reading_Value'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $water_meter_id = $_POST['water_meter_id'] ?? '';
    $meter_reader_id = $_POST['meter_reader_id'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';
    $reading_date = $_POST['reading_date'] ?? '';
    $reading_value = $_POST['reading_value'] ?? '';
    if ($water_meter_id && $meter_reader_id && $staff_id && $reading_date && $reading_value) {
        $stmt = $conn->prepare('UPDATE Meter_Reading SET WaterMeter_ID=?, MeterReader_ID=?, Staff_ID=?, Reading_Date=?, Reading_Value=? WHERE Reading_ID=?');
        $stmt->bind_param('iiisdi', $water_meter_id, $meter_reader_id, $staff_id, $reading_date, $reading_value, $id);
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header('Location: meter_reading_list.php?success=Meter reading updated successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
            $stmt->close();
        }
    } else {
        $error = 'All fields are required!';
    }
}

$page_title = 'Edit Meter Reading';
$page_icon = 'fas fa-chart-line';
$page_subtitle = 'Edit meter reading';
include 'includes/header.php';
?>
<div class="container fade-in">
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-chart-line"></i> Edit Meter Reading
            </div>
            <div class="header-actions">
                <a href="meter_reading_list.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <h1>Edit Meter Reading</h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label for="water_meter_id"><i class="fas fa-tachometer-alt"></i> Water Meter</label>
            <select id="water_meter_id" name="water_meter_id" required>
                <option value="">Select Water Meter</option>
                <?php foreach ($meters as $meter): ?>
                    <option value="<?= $meter['WaterMeter_ID'] ?>" <?= ($water_meter_id == $meter['WaterMeter_ID']) ? 'selected' : '' ?>>
                        #<?= $meter['WaterMeter_ID'] ?> - <?= htmlspecialchars($meter['Full_Name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="meter_reader_id"><i class="fas fa-user-cog"></i> Meter Reader</label>
            <select id="meter_reader_id" name="meter_reader_id" required>
                <option value="">Select Meter Reader</option>
                <?php foreach ($readers as $reader): ?>
                    <option value="<?= $reader['MeterReader_ID'] ?>" <?= ($meter_reader_id == $reader['MeterReader_ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($reader['Full_Name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="staff_id"><i class="fas fa-user-tie"></i> Staff</label>
            <select id="staff_id" name="staff_id" required>
                <option value="">Select Staff</option>
                <?php foreach ($staffs as $staff): ?>
                    <option value="<?= $staff['Staff_ID'] ?>" <?= ($staff_id == $staff['Staff_ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($staff['Full_Name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="reading_date"><i class="fas fa-calendar"></i> Reading Date</label>
            <input type="date" id="reading_date" name="reading_date" value="<?= htmlspecialchars($reading_date) ?>" required>
        </div>
        <div class="form-group">
            <label for="reading_value"><i class="fas fa-chart-line"></i> Reading Value</label>
            <input type="number" step="0.01" id="reading_value" name="reading_value" value="<?= htmlspecialchars($reading_value) ?>" required>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Changes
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