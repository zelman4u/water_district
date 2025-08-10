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

$result = $conn->query('SELECT b.*, c.Full_Name as Consumer_Name, s.Full_Name as Staff_Name 
                       FROM Bill b 
                       LEFT JOIN Consumer c ON b.Consumer_ID = c.Consumer_ID 
                       LEFT JOIN Staff s ON b.Staff_ID = s.Staff_ID');

// Set page variables for header
$page_title = 'Bill Management';
$page_icon = 'fas fa-file-invoice';
$page_subtitle = 'Manage water district bills';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="bill_add.php" class="btn btn-success">
        <i class="fas fa-plus"></i> Generate Bill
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
                    <th><i class="fas fa-id-card"></i> Bill ID</th>
                    <th><i class="fas fa-user"></i> Consumer</th>
                    <th><i class="fas fa-user-tie"></i> Staff</th>
                    <th><i class="fas fa-calendar"></i> Billing Date</th>
                    <th><i class="fas fa-money-bill"></i> Amount</th>
                    <th><i class="fas fa-toggle-on"></i> Status</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $row['Bill_ID'] ?></strong></td>
                    <td><?= htmlspecialchars($row['Consumer_Name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($row['Staff_Name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($row['Billing_Date']) ?></td>
                    <td><strong>₱<?= number_format($row['Amount'], 2) ?></strong></td>
                    <td>
                        <span class="badge <?= $row['Status'] === 'Paid' ? 'badge-success' : ($row['Status'] === 'Pending' ? 'badge-warning' : ($row['Status'] === 'Overdue' ? 'badge-danger' : 'badge-secondary')) ?>">
                            <?= htmlspecialchars($row['Status']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-links">
                            <a href="bill_edit.php?id=<?= $row['Bill_ID'] ?>" class="edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="bill_delete.php?id=<?= $row['Bill_ID'] ?>" class="delete" 
                               onclick="return confirm('Are you sure you want to delete this bill?');">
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
            <i class="fas fa-info-circle"></i> No bills found. 
            <a href="bill_add.php" class="btn btn-primary mt-2">Generate your first bill</a>
        </div>
    </div>
<?php endif; ?>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?> 