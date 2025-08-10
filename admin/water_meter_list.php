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

$result = $conn->query('SELECT wm.*, c.Full_Name as Consumer_Name FROM Water_Meter wm LEFT JOIN Consumer c ON wm.Consumer_ID = c.Consumer_ID');

// Set page variables for header
$page_title = 'Water Meter Management';
$page_icon = 'fas fa-tachometer-alt';
$page_subtitle = 'Manage installed water meters';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="water_meter_add.php" class="btn btn-success">
        <i class="fas fa-plus"></i> Add Water Meter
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
                    <th><i class="fas fa-id-card"></i> Meter ID</th>
                    <th><i class="fas fa-user"></i> Consumer</th>
                    <th><i class="fas fa-toggle-on"></i> Status</th>
                    <th><i class="fas fa-calendar"></i> Installation Date</th>
                    <th><i class="fas fa-clock"></i> Created At</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $row['WaterMeter_ID'] ?></strong></td>
                    <td><?= htmlspecialchars($row['Consumer_Name'] ?? 'Unknown') ?></td>
                    <td>
                        <span class="badge <?= $row['Status'] === 'Active' ? 'badge-success' : ($row['Status'] === 'Inactive' ? 'badge-warning' : 'badge-danger') ?>">
                            <?= htmlspecialchars($row['Status']) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars($row['Installation_Date']) ?></td>
                    <td><?= htmlspecialchars($row['Created_At']) ?></td>
                    <td>
                        <div class="action-links">
                            <a href="water_meter_edit.php?id=<?= $row['WaterMeter_ID'] ?>" class="edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="water_meter_delete.php?id=<?= $row['WaterMeter_ID'] ?>" class="delete" 
                               onclick="return confirm('Are you sure you want to delete this water meter?');">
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
            <i class="fas fa-info-circle"></i> No water meters found. 
            <a href="water_meter_add.php" class="btn btn-primary mt-2">Add your first water meter</a>
        </div>
    </div>
<?php endif; ?>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?> 