<?php
// Get counts for sidebar badges
$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Get counts for sidebar
$consumerCount = 0;
$staffCount = 0;
$meterReaderCount = 0;
$waterMeterCount = 0;
$billCount = 0;
$paymentCount = 0;

try {
    $consumerResult = $conn->query('SELECT COUNT(*) as count FROM Consumer');
    if ($consumerResult) {
        $consumerCount = $consumerResult->fetch_assoc()['count'];
    }
    
    $staffResult = $conn->query('SELECT COUNT(*) as count FROM Staff');
    if ($staffResult) {
        $staffCount = $staffResult->fetch_assoc()['count'];
    }
    
    $meterReaderResult = $conn->query('SELECT COUNT(*) as count FROM Meter_Reader');
    if ($meterReaderResult) {
        $meterReaderCount = $meterReaderResult->fetch_assoc()['count'];
    }
    
    $waterMeterResult = $conn->query('SELECT COUNT(*) as count FROM Water_Meter');
    if ($waterMeterResult) {
        $waterMeterCount = $waterMeterResult->fetch_assoc()['count'];
    }
    
    $billResult = $conn->query('SELECT COUNT(*) as count FROM Bill');
    if ($billResult) {
        $billCount = $billResult->fetch_assoc()['count'];
    }
    
    $paymentResult = $conn->query('SELECT COUNT(*) as count FROM Payment');
    if ($paymentResult) {
        $paymentCount = $paymentResult->fetch_assoc()['count'];
    }
} catch (Exception $e) {
    // Handle database errors silently
}

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Sidebar Toggle Button -->
<button class="sidebar-toggle" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <!-- Sidebar Header -->
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="fas fa-tint"></i> TAGOLOAN WATER DISTRICT
        </div>
        <div class="sidebar-subtitle">Management System</div>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-nav">
        <!-- Dashboard Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Dashboard</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="index.php" <?= $current_page === 'index.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- People Management Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">People Management</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="consumer_list.php" <?= $current_page === 'consumer_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-users"></i>
                        <span>Consumers</span>
                        <span class="badge"><?= $consumerCount ?></span>
                    </a>
                </li>
                <li>
                    <a href="staff_list.php" <?= $current_page === 'staff_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-user-tie"></i>
                        <span>Staff</span>
                        <span class="badge"><?= $staffCount ?></span>
                    </a>
                </li>
                <li>
                    <a href="meter_reader_list.php" <?= $current_page === 'meter_reader_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-user-cog"></i>
                        <span>Meter Readers</span>
                        <span class="badge"><?= $meterReaderCount ?></span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Equipment Management Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Equipment Management</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="water_meter_list.php" <?= $current_page === 'water_meter_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Water Meters</span>
                        <span class="badge"><?= $waterMeterCount ?></span>
                    </a>
                </li>
                <li>
                    <a href="meter_reading_list.php" <?= $current_page === 'meter_reading_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-chart-line"></i>
                        <span>Meter Readings</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Billing & Payments Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Billing & Payments</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="bill_list.php" <?= $current_page === 'bill_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-file-invoice"></i>
                        <span>Bills</span>
                        <span class="badge"><?= $billCount ?></span>
                    </a>
                </li>
                <li>
                    <a href="payment_list.php" <?= $current_page === 'payment_list.php' ? 'class="active"' : '' ?>>
                        <i class="fas fa-credit-card"></i>
                        <span>Payments</span>
                        <span class="badge"><?= $paymentCount ?></span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Quick Actions Section -->
        <div class="sidebar-section">
            <div class="sidebar-section-title">Quick Actions</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="consumer_add.php">
                        <i class="fas fa-user-plus"></i>
                        <span>Add Consumer</span>
                    </a>
                </li>
                <li>
                    <a href="staff_add.php">
                        <i class="fas fa-user-plus"></i>
                        <span>Add Staff</span>
                    </a>
                </li>
                <li>
                    <a href="meter_reader_add.php">
                        <i class="fas fa-user-cog"></i>
                        <span>Add Meter Reader</span>
                    </a>
                </li>
                <li>
                    <a href="water_meter_add.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Add Water Meter</span>
                    </a>
                </li>
                <li>
                    <a href="meter_reading_add.php">
                        <i class="fas fa-chart-line"></i>
                        <span>Add Meter Reading</span>
                    </a>
                </li>
                <li>
                    <a href="bill_add.php">
                        <i class="fas fa-file-invoice"></i>
                        <span>Generate Bill</span>
                    </a>
                </li>
                <li>
                    <a href="payment_add.php">
                        <i class="fas fa-credit-card"></i>
                        <span>Record Payment</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="user-info">
            <i class="fas fa-user-circle"></i> Administrator
        </div>
        <div class="location-info">
            Tagoloan, Misamis Oriental
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const toggleBtn = document.querySelector('.sidebar-toggle');
    
    sidebar.classList.toggle('sidebar-collapsed');
    mainContent.classList.toggle('sidebar-collapsed');
    
    if (sidebar.classList.contains('sidebar-collapsed')) {
        toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
    } else {
        toggleBtn.innerHTML = '<i class="fas fa-times"></i>';
    }
}

// Mobile responsive sidebar
function checkMobile() {
    if (window.innerWidth <= 768) {
        document.getElementById('sidebar').classList.add('sidebar-collapsed');
        document.getElementById('mainContent').classList.add('sidebar-collapsed');
    }
}

// Check on load and resize
window.addEventListener('load', checkMobile);
window.addEventListener('resize', checkMobile);
</script> 