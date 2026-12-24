<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT id, name, username, password_hash, role FROM users WHERE username = ? AND status = "Active"');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        header('Location: index.php'); exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>ERP Login</title><link rel="stylesheet" href="assets/style.css"></head>
<body><div class="panel login"><h1>ERP Management Login</h1><p class="muted">Sign in to continue.</p>
<?php if($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
<form method="post"><label>Username</label><input name="username" required><label>Password</label><input type="password" name="password" required><button type="submit">Login</button></form>
<p class="muted">Demo: admin / password</p></div></body></html>
