<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }
$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $barangay = $_POST['barangay'] ?? '';
    if ($fullname && $barangay) {
        $conn = new mysqli('localhost', 'root', '', 'water_district');
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }
        $stmt = $conn->prepare('INSERT INTO Meter_Reader (Full_Name, Contact_Number, Barangay) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $fullname, $contact, $barangay);
        if ($stmt->execute()) {
            // Redirect to list page with success message
            header('Location: meter_reader_list.php?success=Meter reader added successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = 'Full name and barangay are required!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Meter Reader - Water District Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container fade-in">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <div class="header-title">
                    <i class="fas fa-user-plus"></i> Add New Meter Reader
                </div>
                <div class="header-actions">
                    <a href="meter_reader_list.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>

        <h1>Register New Meter Reader</h1>
        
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
                <label for="fullname">
                    <i class="fas fa-user"></i> Full Name
                </label>
                <input type="text" id="fullname" name="fullname" required 
                       placeholder="Enter meter reader's full name" value="<?= htmlspecialchars($fullname ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="contact">
                    <i class="fas fa-phone"></i> Contact Number
                </label>
                <input type="text" id="contact" name="contact" 
                       placeholder="Enter contact number" value="<?= htmlspecialchars($contact ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="barangay">
                    <i class="fas fa-map-marker-alt"></i> Barangay
                </label>
                <input type="text" id="barangay" name="barangay" required 
                       placeholder="Enter barangay assignment" value="<?= htmlspecialchars($barangay ?? '') ?>">
            </div>
            
            <div class="text-center">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Meter Reader
                </button>
                <a href="meter_reader_list.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</body>
</html> 