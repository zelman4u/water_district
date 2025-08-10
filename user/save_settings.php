<?php
// save_settings.php - update rate_per_m3 in settings table
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rate = isset($_POST['rate_per_m3']) ? (float)$_POST['rate_per_m3'] : null;
    if ($rate === null) {
        header('Location: dashboard.php');
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('rate_per_m3', ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    $stmt->execute([number_format($rate, 2, '.', '')]);

    $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 1;
    header("Location: dashboard.php?user_id=".$user_id);
    exit;
}
header('Location: dashboard.php');
exit;
