<?php
// login.php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $row = $res->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['name'] = $row['name'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "User not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login - CryptoTrackr</title>
    <style>
        body{font-family:Arial, sans-serif;background:#f7fafc;padding:30px}
        .box{max-width:420px;margin:40px auto;background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 10px rgba(0,0,0,0.06)}
        input{width:100%;padding:10px;margin:8px 0;border:1px solid #ddd;border-radius:6px}
        .btn{background:#0b6efd;color:#fff;padding:10px;border:none;border-radius:6px;width:100%;cursor:pointer}
        .error{color:#b91c1c;background:#fde8e8;padding:8px;border-radius:6px;margin:8px 0}
        a{color:#0b6efd;text-decoration:none}
    </style>
</head>
<body>
<div class="box">
    <h2>Login to CryptoTrackr</h2>
    <?php if(!empty($error)): ?><div class="error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email address" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn" type="submit">Login</button>
    </form>
    <p style="margin-top:12px">Don't have an account? <a href="register.php">Register</a></p>
</div>
</body>
</html>