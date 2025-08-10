<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

// Initialize variables
$consumerCount = 0;
$staffCount = 0;
$meterReaderCount = 0;
$waterMeterCount = 0;
$billCount = 0;
$paymentCount = 0;
$pendingBills = 0;
$totalRevenue = 0;
$databaseError = false;
$databaseNotExists = false;

// Try to connect to database
try {
    $conn = new mysqli('localhost', 'root', '', 'water_district');
    
    if ($conn->connect_error) {
        $databaseNotExists = true;
    } else {
        // Check if tables exist and get counts for all entities
        try {
            $consumerResult = $conn->query('SELECT COUNT(*) as count FROM Consumer');
            if ($consumerResult) {
                $consumerCount = $consumerResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $staffResult = $conn->query('SELECT COUNT(*) as count FROM Staff');
            if ($staffResult) {
                $staffCount = $staffResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $meterReaderResult = $conn->query('SELECT COUNT(*) as count FROM Meter_Reader');
            if ($meterReaderResult) {
                $meterReaderCount = $meterReaderResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $waterMeterResult = $conn->query('SELECT COUNT(*) as count FROM Water_Meter');
            if ($waterMeterResult) {
                $waterMeterCount = $waterMeterResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $billResult = $conn->query('SELECT COUNT(*) as count FROM Bill');
            if ($billResult) {
                $billCount = $billResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $paymentResult = $conn->query('SELECT COUNT(*) as count FROM Payment');
            if ($paymentResult) {
                $paymentCount = $paymentResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $pendingBillsResult = $conn->query("SELECT COUNT(*) as count FROM Bill WHERE Status = 'Pending'");
            if ($pendingBillsResult) {
                $pendingBills = $pendingBillsResult->fetch_assoc()['count'];
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        try {
            $revenueResult = $conn->query('SELECT SUM(Amount_Paid) as total FROM Payment');
            if ($revenueResult) {
                $totalRevenue = $revenueResult->fetch_assoc()['total'] ?? 0;
            }
        } catch (Exception $e) {
            $databaseError = true;
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    $databaseNotExists = true;
}

// Set page variables for header
$page_title = 'Dashboard';
$page_icon = 'fas fa-tachometer-alt';
$page_subtitle = 'Welcome to the Water District Management System';

// Include header
include 'includes/header.php';
?>

<?php if ($databaseNotExists): ?>
    <div class="alert alert-error" style="margin: 30px;">
        <i class="fas fa-exclamation-triangle"></i> 
        <strong>Database Setup Required:</strong> The 'water_district' database does not exist.
        <br><br>
        <strong>Steps to create the database:</strong>
        <ol style="margin: 10px 0; padding-left: 20px;">
            <li>Open phpMyAdmin in your browser (usually http://localhost/phpmyadmin)</li>
            <li>Click on "New" in the left sidebar</li>
            <li>Enter "water_district" as the database name</li>
            <li>Click "Create" to create the database</li>
            <li>Select the 'water_district' database from the left sidebar</li>
            <li>Go to the 'SQL' tab</li>
            <li>Copy and paste the contents of 'water_district_schema.sql'</li>
            <li>Click 'Go' to execute the schema</li>
            <li>Refresh this page</li>
        </ol>
    </div>
<?php elseif ($databaseError): ?>
    <div class="alert alert-warning" style="margin: 30px;">
        <i class="fas fa-exclamation-triangle"></i> 
        <strong>Database Tables Setup Required:</strong> The database exists but tables are missing.
        <br><br>
        <strong>Steps to setup tables:</strong>
        <ol style="margin: 10px 0; padding-left: 20px;">
            <li>Open phpMyAdmin in your browser</li>
            <li>Select the 'water_district' database</li>
            <li>Go to the 'SQL' tab</li>
            <li>Copy and paste the contents of 'water_district_schema.sql'</li>
            <li>Click 'Go' to execute the schema</li>
            <li>Refresh this page</li>
        </ol>
    </div>
<?php endif; ?>

<!-- Dashboard Stats -->
<div class="dashboard-grid">
    <div class="dashboard-card">
        <h3><i class="fas fa-users"></i> Total Consumers</h3>
        <div class="number"><?= $consumerCount ?></div>
        <div class="description">Registered water consumers</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-user-tie"></i> Total Staff</h3>
        <div class="number"><?= $staffCount ?></div>
        <div class="description">System administrators and staff</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-user-cog"></i> Meter Readers</h3>
        <div class="number"><?= $meterReaderCount ?></div>
        <div class="description">Field meter readers</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-tachometer-alt"></i> Water Meters</h3>
        <div class="number"><?= $waterMeterCount ?></div>
        <div class="description">Installed water meters</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-file-invoice"></i> Total Bills</h3>
        <div class="number"><?= $billCount ?></div>
        <div class="description">Generated bills</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-credit-card"></i> Payments</h3>
        <div class="number"><?= $paymentCount ?></div>
        <div class="description">Completed payments</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-clock"></i> Pending Bills</h3>
        <div class="number" style="color: #FF001E;"><?= $pendingBills ?></div>
        <div class="description">Bills awaiting payment</div>
    </div>
    
    <div class="dashboard-card">
        <h3><i class="fas fa-money-bill-wave"></i> Total Revenue</h3>
        <div class="number" style="color: #28a745;">₱<?= number_format($totalRevenue, 2) ?></div>
        <div class="description">Total collected payments</div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
    <div class="text-center">
        <a href="consumer_add.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Consumer
        </a>
        <a href="staff_add.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Add Staff
        </a>
        <a href="meter_reader_add.php" class="btn btn-primary">
            <i class="fas fa-user-cog"></i> Add Meter Reader
        </a>
        <a href="water_meter_add.php" class="btn btn-primary">
            <i class="fas fa-tachometer-alt"></i> Add Water Meter
        </a>
        <a href="meter_reading_add.php" class="btn btn-primary">
            <i class="fas fa-chart-line"></i> Add Meter Reading
        </a>
        <a href="bill_add.php" class="btn btn-primary">
            <i class="fas fa-file-invoice"></i> Generate Bill
        </a>
        <a href="payment_add.php" class="btn btn-primary">
            <i class="fas fa-credit-card"></i> Record Payment
        </a>
    </div>
</div>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
