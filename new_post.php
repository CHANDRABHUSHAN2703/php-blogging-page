<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$postErr = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title && $content) {
        $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iss", $_SESSION['user_id'], $title, $content);
        $stmt->execute();
        header("Location: index.php");
        exit;
    } else {
        $postErr = "Title and content are required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>New Post</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Create New Post</h2>
    <?php if ($postErr): ?><div><?= htmlspecialchars($postErr) ?></div><?php endif; ?>
    <form method="post">
        <input type="text" name="title" placeholder="Title" required>
        <textarea name="content" rows="6" placeholder="Content" required></textarea>
        <button type="submit">Publish</button>
    </form>
    <a href="index.php">Back to Home</a>
</div>
</body>
</html>
