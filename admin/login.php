<?php
// Login system completely disabled - redirect directly to dashboard
header('Location: index.php');
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Water District Tagoloan</title>
    <link rel="stylesheet" href="assets/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container fade-in">
        <div class="text-center">
            <h1><i class="fas fa-tint"></i> Water District Management</h1>
            <p class="mb-4">Login system disabled - redirecting to dashboard</p>
        </div>
        
        <div class="text-center">
            <a href="index.php" class="btn btn-primary">
                <i class="fas fa-arrow-right"></i> Go to Dashboard
            </a>
        </div>
    </div>
</body>
</html>
