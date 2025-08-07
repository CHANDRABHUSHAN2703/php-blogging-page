<?php
session_start();
require_once 'config.php';

$message = "";
$username = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        // Select plain-text 'password' column from DB
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Compare plain-text passwords directly (not recommended)
            if ($password === $user['password']) {
                // Password matches, set session and redirect
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: index.php");
                exit;
            } else {
                $message = "❌ Invalid credentials";
            }
        } else {
            $message = "❌ User not found";
        }

        $stmt->close();
    } else {
        $message = "❗ Please enter both username and password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if ($message): ?>
        <div style="color: red; margin-bottom: 15px;"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post" action="">
        <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($username) ?>" required autofocus>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <hr>
    <p>Don't have an account? <a href="register.php">Register here.</a></p>
</div>
</body>
</html>
