<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'water_district');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
$error = '';
$id = $_GET['id'] ?? '';
if (!$id) {
    header('Location: review_list.php');
    exit;
}
$consumers = $conn->query('SELECT ConsumerID, FullName FROM consumer');
$bills = $conn->query('SELECT BillID FROM bill');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $consumer_id = $_POST['consumer_id'] ?? '';
    $bill_id = $_POST['bill_id'] ?? '';
    $review_text = $_POST['review_text'] ?? '';
    $review_date = $_POST['review_date'] ?? '';
    if ($consumer_id && $bill_id && $review_text && $review_date) {
        $stmt = $conn->prepare('UPDATE reviews SET ConsumerID=?, BillID=?, ReviewText=?, ReviewDate=? WHERE ReviewID=?');
        $stmt->bind_param('iissi', $consumer_id, $bill_id, $review_text, $review_date, $id);
        if ($stmt->execute()) {
            header('Location: review_list.php');
            exit;
        } else {
            $error = 'Error: ' . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = 'All fields are required!';
    }
}
$stmt = $conn->prepare('SELECT * FROM reviews WHERE ReviewID=?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$review = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Review</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
    <h1>Edit Review</h1>
    <?php if ($error): ?><div style="color:red;"> <?= htmlspecialchars($error) ?> </div><?php endif; ?>
    <form method="post">
        <label>Consumer</label><br>
        <select name="consumer_id" required>
            <option value="">Select</option>
            <?php foreach ($consumers as $consumer): ?>
                <option value="<?= $consumer['ConsumerID'] ?>" <?= $review['ConsumerID'] == $consumer['ConsumerID'] ? 'selected' : '' ?>><?= htmlspecialchars($consumer['FullName']) ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Bill</label><br>
        <select name="bill_id" required>
            <option value="">Select</option>
            <?php foreach ($bills as $bill): ?>
                <option value="<?= $bill['BillID'] ?>" <?= $review['BillID'] == $bill['BillID'] ? 'selected' : '' ?>><?= $bill['BillID'] ?></option>
            <?php endforeach; ?>
        </select><br><br>
        <label>Review</label><br>
        <textarea name="review_text" required><?= htmlspecialchars($review['ReviewText']) ?></textarea><br><br>
        <label>Date</label><br>
        <input type="date" name="review_date" value="<?= htmlspecialchars($review['ReviewDate']) ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
    <a href="review_list.php" style="color:#1E3C65;">Back to List</a>
</div>
</body>
</html>
