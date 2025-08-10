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

$result = $conn->query('SELECT mr.*, wm.WaterMeter_ID, c.Full_Name as Consumer_Name, 
                       mrd.Full_Name as MeterReader_Name, s.Full_Name as Staff_Name 
                       FROM Meter_Reading mr 
                       LEFT JOIN Water_Meter wm ON mr.WaterMeter_ID = wm.WaterMeter_ID 
                       LEFT JOIN Consumer c ON wm.Consumer_ID = c.Consumer_ID 
                       LEFT JOIN Meter_Reader mrd ON mr.MeterReader_ID = mrd.MeterReader_ID 
                       LEFT JOIN Staff s ON mr.Staff_ID = s.Staff_ID');

// Set page variables for header
$page_title = 'Meter Reading Management';
$page_icon = 'fas fa-chart-line';
$page_subtitle = 'Manage water meter readings';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="meter_reading_add.php" class="btn btn-success">
        <i class="fas fa-plus"></i> Add Meter Reading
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
                    <th><i class="fas fa-id-card"></i> Reading ID</th>
                    <th><i class="fas fa-user"></i> Consumer</th>
                    <th><i class="fas fa-tachometer-alt"></i> Meter ID</th>
                    <th><i class="fas fa-user-cog"></i> Meter Reader</th>
                    <th><i class="fas fa-user-tie"></i> Staff</th>
                    <th><i class="fas fa-calendar"></i> Reading Date</th>
                    <th><i class="fas fa-chart-line"></i> Reading Value</th>
                    <th><i class="fas fa-cogs"></i> Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $row['Reading_ID'] ?></strong></td>
                    <td><?= htmlspecialchars($row['Consumer_Name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($row['WaterMeter_ID']) ?></td>
                    <td><?= htmlspecialchars($row['MeterReader_Name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($row['Staff_Name'] ?? 'Unknown') ?></td>
                    <td><?= htmlspecialchars($row['Reading_Date']) ?></td>
                    <td><strong><?= htmlspecialchars($row['Reading_Value']) ?></strong></td>
                    <td>
                        <div class="action-links">
                            <a href="meter_reading_edit.php?id=<?= $row['Reading_ID'] ?>" class="edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="meter_reading_delete.php?id=<?= $row['Reading_ID'] ?>" class="delete" 
                               onclick="return confirm('Are you sure you want to delete this meter reading?');">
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
            <i class="fas fa-info-circle"></i> No meter readings found. 
            <a href="meter_reading_add.php" class="btn btn-primary mt-2">Add your first meter reading</a>
        </div>
    </div>
<?php endif; ?>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
<?php $conn->close(); ?> 