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
    header('Location: bill_list.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch dropdown data
$readings = $conn->query('SELECT mr.Reading_ID, c.Full_Name, mr.Reading_Date FROM Meter_Reading mr LEFT JOIN Water_Meter wm ON mr.WaterMeter_ID = wm.WaterMeter_ID LEFT JOIN Consumer c ON wm.Consumer_ID = c.Consumer_ID ORDER BY mr.Reading_Date DESC');
$staffs = $conn->query('SELECT Staff_ID, Full_Name FROM Staff ORDER BY Full_Name');
$consumers = $conn->query('SELECT Consumer_ID, Full_Name FROM Consumer ORDER BY Full_Name');

// Fetch current bill
$stmt = $conn->prepare('SELECT * FROM Bill WHERE Bill_ID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$bill = $result->fetch_assoc();
$stmt->close();

if (!$bill) {
    $conn->close();
    header('Location: bill_list.php?error=Bill not found');
    exit;
}

$reading_id = $bill['Reading_ID'];
$staff_id = $bill['Staff_ID'];
$consumer_id = $bill['Consumer_ID'];
$billing_date = $bill['Billing_Date'];
$amount = $bill['Amount'];
$status = $bill['Status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reading_id = $_POST['reading_id'] ?? '';
    $staff_id = $_POST['staff_id'] ?? '';
    $consumer_id = $_POST['consumer_id'] ?? '';
    $billing_date = $_POST['billing_date'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $status = $_POST['status'] ?? '';
    if ($reading_id && $staff_id && $consumer_id && $billing_date && $amount && $status) {
        $stmt = $conn->prepare('UPDATE Bill SET Reading_ID=?, Staff_ID=?, Consumer_ID=?, Billing_Date=?, Amount=?, Status=? WHERE Bill_ID=?');
        $stmt->bind_param('iiisdsi', $reading_id, $staff_id, $consumer_id, $billing_date, $amount, $status, $id);
        if ($stmt->execute()) {
            $stmt->close();
            $conn->close();
            header('Location: bill_list.php?success=Bill updated successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
            $stmt->close();
        }
    } else {
        $error = 'All fields are required!';
    }
}

$page_title = 'Edit Bill';
$page_icon = 'fas fa-file-invoice';
$page_subtitle = 'Edit bill';
include 'includes/header.php';
?>
<div class="container fade-in">
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-file-invoice"></i> Edit Bill
            </div>
            <div class="header-actions">
                <a href="bill_list.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <h1>Edit Bill</h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label for="reading_id"><i class="fas fa-chart-line"></i> Meter Reading</label>
            <select id="reading_id" name="reading_id" required>
                <option value="">Select Meter Reading</option>
                <?php foreach ($readings as $reading): ?>
                    <option value="<?= $reading['Reading_ID'] ?>" <?= ($reading_id == $reading['Reading_ID']) ? 'selected' : '' ?>>
                        #<?= $reading['Reading_ID'] ?> - <?= htmlspecialchars($reading['Full_Name']) ?> (<?= htmlspecialchars($reading['Reading_Date']) ?>)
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
            <label for="consumer_id"><i class="fas fa-user"></i> Consumer</label>
            <select id="consumer_id" name="consumer_id" required>
                <option value="">Select Consumer</option>
                <?php foreach ($consumers as $consumer): ?>
                    <option value="<?= $consumer['Consumer_ID'] ?>" <?= ($consumer_id == $consumer['Consumer_ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($consumer['Full_Name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="billing_date"><i class="fas fa-calendar"></i> Billing Date</label>
            <input type="date" id="billing_date" name="billing_date" value="<?= htmlspecialchars($billing_date) ?>" required>
        </div>
        <div class="form-group">
            <label for="amount"><i class="fas fa-money-bill"></i> Amount</label>
            <input type="number" step="0.01" id="amount" name="amount" value="<?= htmlspecialchars($amount) ?>" required>
        </div>
        <div class="form-group">
            <label for="status"><i class="fas fa-toggle-on"></i> Status</label>
            <select id="status" name="status" required>
                <option value="">Select Status</option>
                <option value="Pending" <?= ($status === 'Pending') ? 'selected' : '' ?>>Pending</option>
                <option value="Paid" <?= ($status === 'Paid') ? 'selected' : '' ?>>Paid</option>
                <option value="Overdue" <?= ($status === 'Overdue') ? 'selected' : '' ?>>Overdue</option>
                <option value="Cancelled" <?= ($status === 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Changes
            </button>
            <a href="bill_list.php" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
</div>
<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?>