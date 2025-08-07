<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Handle delete
if (isset($_GET['delete'])) {
    $postId = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $postId, $_SESSION['user_id']);
    $stmt->execute();
    header("Location: manage_posts.php");
    exit;
}

// Fetch user's posts
$stmt = $conn->prepare("SELECT id, title, created_at FROM posts WHERE user_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Posts</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js"></script>
</head>
<body>
<div class="container">
    <h2>Manage My Posts</h2>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div>
            <h4><?= htmlspecialchars($row['title']) ?></h4>
            <span><?= $row['created_at'] ?></span>
            <button onclick="confirmDelete(<?= $row['id'] ?>)">Delete</button>
        </div>
    <?php endwhile; ?>
    <a href="index.php">Back to Home</a>
</div>
</body>
</html>
