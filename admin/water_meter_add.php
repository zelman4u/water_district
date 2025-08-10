<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consumer_id = $_POST['consumer_id'] ?? '';
    $status = $_POST['status'] ?? '';
    $installation_date = $_POST['installation_date'] ?? '';
    if ($consumer_id && $status) {
        $conn = new mysqli('localhost', 'root', '', 'water_district');
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }
        $stmt = $conn->prepare('INSERT INTO Water_Meter (Consumer_ID, Status, Installation_Date) VALUES (?, ?, ?)');
        $stmt->bind_param('iss', $consumer_id, $status, $installation_date);
        if ($stmt->execute()) {
            $success = 'Water meter added successfully!';
            // Clear form data after successful submission
            $consumer_id = $status = $installation_date = '';
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = 'Consumer and status are required!';
    }
}

// Get consumers for dropdown
$conn = new mysqli('localhost', 'root', '', 'water_district');
$consumers = $conn->query('SELECT Consumer_ID, Full_Name, Address FROM Consumer ORDER BY Full_Name');

// Pre-select consumer if provided via GET
if (!isset($consumer_id) || $consumer_id === '') {
    $consumer_id = $_GET['consumer_id'] ?? '';
}

if (!isset($status)) {
    $status = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Water Meter - Water District Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container fade-in">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-title">
                    <i class="fas fa-tachometer-alt"></i> Add New Water Meter
                </div>
                <div class="header-actions">
                    <a href="water_meter_list.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <h1>Install New Water Meter</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>
        
        <form method="post" style="max-width: 600px; margin: 0 auto;">
            <div class="form-group">
                <label for="consumer_id">
                    <i class="fas fa-user"></i> Consumer
                </label>
                <select id="consumer_id" name="consumer_id" required <?= isset($_GET['consumer_id']) ? 'disabled' : '' ?>>
                    <option value="">Select Consumer</option>
                    <?php while($consumer = $consumers->fetch_assoc()): ?>
                        <?php if (!empty($_GET['consumer_id']) && $_GET['consumer_id'] != $consumer['Consumer_ID']) continue; ?>
                        <option value="<?= $consumer['Consumer_ID'] ?>" <?= ($consumer_id == $consumer['Consumer_ID']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($consumer['Full_Name']) ?> - <?= htmlspecialchars($consumer['Address']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <?php if (isset($_GET['consumer_id'])): ?>
                    <input type="hidden" name="consumer_id" value="<?= htmlspecialchars($_GET['consumer_id']) ?>">
                <?php endif; ?>
            </div>
            
            <div class="form-group">
                <label for="status">
                    <i class="fas fa-info-circle"></i> Status
                </label>
                <select id="status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="Active" <?= ($status === 'Active') ? 'selected' : '' ?>>Active</option>
                    <option value="Inactive" <?= ($status === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                    <option value="Maintenance" <?= ($status === 'Maintenance') ? 'selected' : '' ?>>Maintenance</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="installation_date">
                    <i class="fas fa-calendar"></i> Installation Date
                </label>
                <input type="date" id="installation_date" name="installation_date" 
                       value="<?= htmlspecialchars($installation_date ?? '') ?>">
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Install Water Meter
                </button>
                <a href="water_meter_list.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?> 