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

$result = $conn->query('SELECT * FROM Meter_Reader');

// Get success/error messages from URL parameters
$success_message = $_GET['success'] ?? '';
$error_message = $_GET['error'] ?? '';

// Set page variables for header
$page_title = 'Meter Reader Management';
$page_icon = 'fas fa-user-cog';
$page_subtitle = 'Manage field meter readers';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="meter_reader_add.php" class="btn btn-success">
        <i class="fas fa-plus"></i> Add Meter Reader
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
                    <th><i class="fas fa-phone"></i> Contact Number</th>
                    <th><i class="fas fa-map-marker-alt"></i> Barangay</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $row['MeterReader_ID'] ?></strong></td>
                    <td><?= htmlspecialchars($row['Full_Name']) ?></td>
                    <td><?= htmlspecialchars($row['Contact_Number']) ?></td>
                    <td><?= htmlspecialchars($row['Barangay']) ?></td>
                    <td>
                        <div class="action-links">
                            <a href="meter_reader_edit.php?id=<?= $row['MeterReader_ID'] ?>" class="edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="meter_reader_delete.php?id=<?= $row['MeterReader_ID'] ?>" class="delete" 
                               onclick="return confirm('Are you sure you want to delete this meter reader?');">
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
            <i class="fas fa-info-circle"></i> No meter readers found. 
            <a href="meter_reader_add.php" class="btn btn-primary mt-2">Add your first meter reader</a>
        </div>
    </div>
<?php endif; ?>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?> 