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
    $address = $_POST['address'] ?? '';
    $contact = $_POST['contact'] ?? '';
    
    if ($fullname && $address && $contact) {
        $conn = new mysqli('localhost', 'root', '', 'water_district');
        if ($conn->connect_error) {
            die('Connection failed: ' . $conn->connect_error);
        }
        
        $stmt = $conn->prepare('INSERT INTO Consumer (Full_Name, Address, Contact_Number) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $fullname, $address, $contact);
        
        if ($stmt->execute()) {
            // Redirect with success message
            header('Location: consumer_list.php?success=Consumer added successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
        $conn->close();
    } else {
        $error = 'All fields are required!';
    }
}

// Set page variables for header
$page_title = 'Add Consumer';
$page_icon = 'fas fa-user-plus';
$page_subtitle = 'Register new water district consumer';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="consumer_list.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Consumer List
    </a>
</div>

<?php if ($error): ?>
    <div class="alert alert-error" style="margin: 0 40px 20px;">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<div style="padding: 0 40px 40px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 40px; border-radius: 16px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06); border: 1px solid #e9ecef;">
        <h2 style="color: #010313; margin-bottom: 30px; text-align: center;">
            <i class="fas fa-user-plus"></i> Register New Consumer
        </h2>
        
        <form method="post">
            <div class="form-group">
                <label for="fullname">
                    <i class="fas fa-user"></i> Full Name
                </label>
                <input type="text" id="fullname" name="fullname" required 
                       placeholder="Enter consumer's full name" value="<?= htmlspecialchars($fullname ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="address">
                    <i class="fas fa-map-marker-alt"></i> Address
                </label>
                <textarea id="address" name="address" required 
                          placeholder="Enter complete address" rows="3"><?= htmlspecialchars($address ?? '') ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="contact">
                    <i class="fas fa-phone"></i> Contact Number
                </label>
                <input type="text" id="contact" name="contact" required 
                       placeholder="Enter contact number" value="<?= htmlspecialchars($contact ?? '') ?>">
            </div>
            
            <div class="text-center" style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Consumer
                </button>
                <a href="consumer_list.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

    </div> <!-- Close main-content -->

<?php include 'includes/sidebar.php'; ?>
</body>
</html>
