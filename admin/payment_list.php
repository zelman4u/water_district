<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$result = $conn->query('SELECT p.*, b.Bill_ID, c.Full_Name as Consumer_Name 
                       FROM Payment p 
                       LEFT JOIN Bill b ON p.Bill_ID = b.Bill_ID 
                       LEFT JOIN Consumer c ON b.Consumer_ID = c.Consumer_ID');

// Set page variables for header
$page_title = 'Payment Management';
$page_icon = 'fas fa-credit-card';
$page_subtitle = 'Manage water district payments';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="payment_add.php" class="btn btn-success">
        <i class="fas fa-plus"></i> Record Payment
    </a>
    <a href="index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<?php if ($result && $result->num_rows > 0): ?>
    <div class="table-container" style="margin: 0 40px 40px;">
        <table>
            <thead>
                <tr>
                    <th><i class="fas fa-id-card"></i> Payment ID</th>
                    <th><i class="fas fa-user"></i> Consumer</th>
                    <th><i class="fas fa-file-invoice"></i> Bill ID</th>
                    <th><i class="fas fa-calendar"></i> Payment Date</th>
                    <th><i class="fas fa-money-bill"></i> Amount Paid</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $row['Payment_ID'] ?></strong></td>
                    <td><?= htmlspecialchars($row['Consumer_Name'] ?? 'Unknown') ?></td>
                    <td><strong>#<?= htmlspecialchars($row['Bill_ID']) ?></strong></td>
                    <td><?= htmlspecialchars($row['Payment_Date']) ?></td>
                    <td><strong>₱<?= number_format($row['Amount_Paid'], 2) ?></strong></td>
                    <td>
                        <div class="action-links">
                            <a href="payment_edit.php?id=<?= $row['Payment_ID'] ?>" class="edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="payment_delete.php?id=<?= $row['Payment_ID'] ?>" class="delete" 
                               onclick="return confirm('Are you sure you want to delete this payment?');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="text-center" style="margin: 40px;">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No payments found. 
            <a href="payment_add.php" class="btn btn-primary mt-2">Record your first payment</a>
        </div>
    </div>
<?php endif; ?>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?> 