<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

$error = '';
$success = '';
$meter_reader = null;

// Get meter reader ID from URL
$id = $_GET['id'] ?? '';

if (!$id) {
    header('Location: meter_reader_list.php?error=Invalid meter reader ID');
    exit;
}

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Fetch meter reader data
$stmt = $conn->prepare('SELECT * FROM Meter_Reader WHERE MeterReader_ID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header('Location: meter_reader_list.php?error=Meter reader not found');
    exit;
}

$meter_reader = $result->fetch_assoc();
$stmt->close();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    
    if ($fullname && $barangay) {
        $stmt = $conn->prepare('UPDATE Meter_Reader SET Full_Name = ?, Contact_Number = ?, Barangay = ? WHERE MeterReader_ID = ?');
        $stmt->bind_param('sssi', $fullname, $contact, $barangay, $id);
        
        if ($stmt->execute()) {
            // Redirect to list page with success message
            header('Location: meter_reader_list.php?success=Meter reader updated successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = 'Full name and barangay are required!';
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Meter Reader - Water District Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container fade-in">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-title">
                    <i class="fas fa-user-edit"></i> Edit Meter Reader
                </div>
                <div class="header-actions">
                    <a href="meter_reader_list.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <h1>Edit Meter Reader</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <form method="post" style="max-width: 600px; margin: 0 auto;">
            <div class="form-group">
                <label for="fullname">
                    <i class="fas fa-user"></i> Full Name
                </label>
                <input type="text" id="fullname" name="fullname" required 
                       placeholder="Enter meter reader's full name" 
                       value="<?= htmlspecialchars($meter_reader['Full_Name'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="contact">
                    <i class="fas fa-phone"></i> Contact Number
                </label>
                <input type="text" id="contact" name="contact" 
                       placeholder="Enter contact number" 
                       value="<?= htmlspecialchars($meter_reader['Contact_Number'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="barangay">
                    <i class="fas fa-map-marker-alt"></i> Barangay
                </label>
                <input type="text" id="barangay" name="barangay" required 
                       placeholder="Enter barangay assignment" 
                       value="<?= htmlspecialchars($meter_reader['Barangay'] ?? '') ?>">
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Meter Reader
                </button>
                <a href="meter_reader_list.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html> 