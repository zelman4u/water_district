<?php
// session_start();
// if (!isset($_SESSION['admin'])) {
//     header('Location: login.php');
//     exit;
// }

$error = '';
$success = '';

if (!isset($_GET['id'])) {
    header('Location: staff_list.php');
    exit;
}

$id = $_GET['id'];

$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $role = $_POST['role'] ?? '';
    
    if ($fullname && $email && $contact && $role) {
        $stmt = $conn->prepare('UPDATE Staff SET Full_Name = ?, Email = ?, Contact_Number = ?, Role = ? WHERE Staff_ID = ?');
        $stmt->bind_param('ssssi', $fullname, $email, $contact, $role, $id);
        
        if ($stmt->execute()) {
            // Redirect with success message
            header('Location: staff_list.php?success=Staff member updated successfully!');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = 'All fields are required!';
    }
}

$stmt = $conn->prepare('SELECT * FROM Staff WHERE Staff_ID = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$staff = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$staff) {
    header('Location: staff_list.php');
    exit;
}

// Set page variables for header
$page_title = 'Edit Staff';
$page_icon = 'fas fa-edit';
$page_subtitle = 'Update staff member information';

// Include header
include 'includes/header.php';
?>

<!-- Action Buttons -->
<div style="padding: 0 40px 20px;">
    <a href="staff_list.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Staff List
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
            <i class="fas fa-edit"></i> Update Staff Member Information
        </h2>
        
        <form method="post">
            <div class="form-group">
                <label for="fullname">
                    <i class="fas fa-user"></i> Full Name
                </label>
                <input type="text" id="fullname" name="fullname" required 
                       placeholder="Enter staff member's full name" 
                       value="<?= htmlspecialchars($staff['Full_Name'] ?? $staff['FullName'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email Address
                </label>
                <input type="email" id="email" name="email" required 
                       placeholder="Enter email address" 
                       value="<?= htmlspecialchars($staff['Email'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="contact">
                    <i class="fas fa-phone"></i> Contact Number
                </label>
                <input type="text" id="contact" name="contact" required 
                       placeholder="Enter contact number" 
                       value="<?= htmlspecialchars($staff['Contact_Number'] ?? '') ?>">
            </div>
            
            <div class="form-group">
                <label for="role">
                    <i class="fas fa-user-tag"></i> Role
                </label>
                <select id="role" name="role" required>
                    <option value="">Select Role</option>
                    <option value="Administrator" <?= ($staff['Role'] ?? '') === 'Administrator' ? 'selected' : '' ?>>Administrator</option>
                    <option value="Manager" <?= ($staff['Role'] ?? '') === 'Manager' ? 'selected' : '' ?>>Manager</option>
                    <option value="Staff" <?= ($staff['Role'] ?? '') === 'Staff' ? 'selected' : '' ?>>Staff</option>
                </select>
            </div>
            
            <div class="text-center" style="margin-top: 30px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Staff Member
                </button>
                <a href="staff_list.php" class="btn btn-secondary">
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
