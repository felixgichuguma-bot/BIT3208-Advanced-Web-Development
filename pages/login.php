<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id']    = (int)$user['id'];
        $_SESSION['user_name']  = $user['full_name'];
        $_SESSION['user_email'] = $user['email'];
        header('Location: ' . base_url('pages/order.php'));
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — AquaPure</title>
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="page-auth" style="background-image:url('<?= base_url('assets/images/auth-bg.jpg') ?>')">
<div class="auth-wrap">
  <a class="brand brand-light" href="<?= base_url('index.php') ?>"><span class="drop"></span> AquaPure</a>
  <div class="auth-card">
    <h1>Welcome back</h1>
    <p class="muted">Log in to place your next order.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <label>Email<input type="email" name="email" required value="<?= e($email) ?>"></label>
      <label>Password<input type="password" name="password" required></label>
      <button class="btn btn-primary big full" type="submit">Log in</button>
    </form>
    <p class="muted center">New here? <a href="<?= base_url('pages/signup.php') ?>">Create an account</a></p>
  </div>
</div>
</body></html>
