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

$result = $conn->query('SELECT * FROM Staff');

// Get success/error messages from URL parameters
$success_message = $_GET['success'] ?? '';
$error_message = $_GET['error'] ?? '';

// Set page variables for header
$page_title = 'Staff Management';
$page_icon = 'fas fa-user-tie';
$page_subtitle = 'Manage water district staff members';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="staff_add.php" class="btn btn-success">
        <i class="fas fa-plus"></i> Add Staff
    </a>
    <a href="index.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>
</div>

<?php if ($success_message): ?>
    <div class="alert alert-success" style="margin: 0 40px 20px;">
        <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success_message) ?>
    </div>
<?php endif; ?>

<?php if ($error_message): ?>
    <div class="alert alert-error" style="margin: 0 40px 20px;">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error_message) ?>
    </div>
<?php endif; ?>

<?php if ($result && $result->num_rows > 0): ?>
    <div class="table-container" style="margin: 0 40px 40px;">
        <table>
            <thead>
                <tr>
                    <th><i class="fas fa-id-card"></i> ID</th>
                    <th><i class="fas fa-user"></i> Full Name</th>
                    <th><i class="fas fa-envelope"></i> Email</th>
                    <th><i class="fas fa-phone"></i> Contact Number</th>
                    <th><i class="fas fa-user-tag"></i> Role</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $row['Staff_ID'] ?></strong></td>
                    <td><?= htmlspecialchars($row['Full_Name'] ?? $row['FullName'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['Email'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['Contact_Number'] ?? 'N/A') ?></td>
                    <td><span class="badge"><?= htmlspecialchars($row['Role'] ?? 'N/A') ?></span></td>
                    <td>
                        <div class="action-links">
                            <a href="staff_edit.php?id=<?= $row['Staff_ID'] ?>" class="edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="staff_delete.php?id=<?= $row['Staff_ID'] ?>" class="delete" 
                               onclick="return confirm('Are you sure you want to delete this staff member?');">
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
            <i class="fas fa-info-circle"></i> No staff members found. 
            <a href="staff_add.php" class="btn btn-primary mt-2">Add your first staff member</a>
        </div>
    </div>
<?php endif; ?>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?>
