<?php
session_start();
require_once 'config.php';

// Fetch posts from DB
$stmt = $conn->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY created_at DESC");
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Blog Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h1>Welcome to the Blog!</h1>
    <p>"Welcome to our blog – your go-to destination for fresh ideas, insightful stories, and a daily dose of inspiration. Whether you're here to learn, explore, or simply unwind, we've got something for everyone. Start reading and discover what sparks your curiosity!"</p>
    <br><br>
    <div>
        <?php if(isset($_SESSION['user_id'])): ?>
            Hello, <?= htmlspecialchars($_SESSION['username']) ?> |
           <a href="logout.php">Logout</a>|
           <a href="new_post.php">Create New Post</a> |
            <a href="manage_posts.php">Manage My Posts</a>|
        <?php else: ?>
            <a href="login.php">Login</a> |
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>

    <hr>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="post">
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <div><?= nl2br(htmlspecialchars($row['content'])) ?></div>
            <small>
                By <?= htmlspecialchars($row['username']) ?> at <?= $row['created_at'] ?>
            </small>
        </div>
    <?php endwhile; ?>
</div>
<footer class="footer">
    <div class="container footer-content">
        <p>Created by <strong>Chandra Bhushan Pathak</strong></p>

        <p>You can reach me at </p>
        <div class="social-links">
            <p><a href="https://github.com/CHANDRABHUSHAN2703" target="_blank" rel="noopener" aria-label="GitHub">
                <img src="assets/icons/git.png" alt="GitHub" class="social-icon" width="24" height="24"> &nbsp;<i>GITHUB</i>
            </a></p>
            <p><a href="www.linkedin.com/in/chandra-bhushanpathak" target="_blank" rel="noopener" aria-label="LinkedIn">
                <img src="assets/icons/linked.png" alt="LinkedIn" class="social-icon" width="24" height="24">&nbsp;<I>LINKEDIN</I>
            </a></p>
            <p><a href="https://www.instagram.com/chandrabhushan.2703?igsh=MXFwd3dudXBvcGtyYQ==" target="_blank" rel="noopener" aria-label="Instagram">
                <img src="assets/icons/ig.png" alt="Instagram" class="social-icon" width="28" height="28">&nbsp;<i>INSTAGRAM</i>
            </a></p>
            <p><a href="http://x.com/Chand37080" target="_blank" rel="noopener" aria-label="Twitter">
                <img src="assets/icons/x.png" alt="Twitter" class="social-icon" width="24" height="24">&nbsp;<i>TWITTER</i>
            </a></p>
        </div>
        <p>&copy; <?= date("Y") ?> Your Blog Platform. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
