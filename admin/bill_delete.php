<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }
$error = '';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: bill_list.php');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch current bill
$stmt = $conn->prepare('SELECT b.*, c.Full_Name as Consumer_Name, s.Full_Name as Staff_Name FROM Bill b LEFT JOIN Consumer c ON b.Consumer_ID = c.Consumer_ID LEFT JOIN Staff s ON b.Staff_ID = s.Staff_ID WHERE b.Bill_ID = ?');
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('DELETE FROM Bill WHERE Bill_ID = ?');
    $stmt->bind_param('i', $id);
    if ($stmt->execute()) {
        $stmt->close();
        $conn->close();
        header('Location: bill_list.php?success=Bill deleted successfully!');
        exit;
    } else {
        $error = 'Error: ' . $stmt->error;
        $stmt->close();
    }
}

$page_title = 'Delete Bill';
$page_icon = 'fas fa-file-invoice';
$page_subtitle = 'Delete bill';
include 'includes/header.php';
?>
<div class="container fade-in">
    <div class="header">
        <div class="header-content">
            <div class="header-title">
                <i class="fas fa-file-invoice"></i> Delete Bill
            </div>
            <div class="header-actions">
                <a href="bill_list.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <h1>Delete Bill</h1>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <form method="post" style="max-width: 600px; margin: 0 auto;">
        <div class="form-group">
            <label><i class="fas fa-user"></i> Consumer</label>
            <input type="text" value="<?= htmlspecialchars($bill['Consumer_Name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-user-tie"></i> Staff</label>
            <input type="text" value="<?= htmlspecialchars($bill['Staff_Name']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-calendar"></i> Billing Date</label>
            <input type="text" value="<?= htmlspecialchars($bill['Billing_Date']) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-money-bill"></i> Amount</label>
            <input type="text" value="₱<?= number_format($bill['Amount'], 2) ?>" disabled>
        </div>
        <div class="form-group">
            <label><i class="fas fa-toggle-on"></i> Status</label>
            <input type="text" value="<?= htmlspecialchars($bill['Status']) ?>" disabled>
        </div>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Are you sure you want to delete this bill? This action cannot be undone.
        </div>
        <div class="text-center">
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-trash"></i> Delete Bill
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