<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$errors = [];
$old = ['full_name'=>'','email'=>'','phone'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['email']     = trim($_POST['email'] ?? '');
    $old['phone']     = trim($_POST['phone'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm          = $_POST['confirm']  ?? '';

    if ($old['full_name'] === '' || strlen($old['full_name']) > 100) $errors[] = 'Enter your full name.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))            $errors[] = 'Enter a valid email.';
    if (!preg_match('/^[0-9+ ]{7,20}$/', $old['phone']))              $errors[] = 'Enter a valid phone number.';
    if (strlen($password) < 6)                                        $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                                       $errors[] = 'Passwords do not match.';

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$old['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'An account with that email already exists.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (full_name,email,phone,password_hash) VALUES (?,?,?,?)');
            $stmt->execute([
                $old['full_name'], $old['email'], $old['phone'],
                password_hash($password, PASSWORD_DEFAULT)
            ]);
            $_SESSION['user_id']    = (int)$pdo->lastInsertId();
            $_SESSION['user_name']  = $old['full_name'];
            $_SESSION['user_email'] = $old['email'];
            header('Location: ' . base_url('pages/order.php'));
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign up — AquaPure</title>
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="page-auth" style="background-image:url('<?= base_url('assets/images/auth-bg.jpg') ?>')">
<div class="auth-wrap">
  <a class="brand brand-light" href="<?= base_url('index.php') ?>"><span class="drop"></span> AquaPure</a>
  <div class="auth-card">
    <h1>Create your account</h1>
    <p class="muted">Start ordering pure water in seconds.</p>

    <?php if ($errors): ?>
      <div class="alert"><?php foreach ($errors as $err) echo '<div>• '.e($err).'</div>'; ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <label>Full name
        <input name="full_name" required value="<?= e($old['full_name']) ?>">
      </label>
      <label>Email
        <input type="email" name="email" required value="<?= e($old['email']) ?>">
      </label>
      <label>Phone
        <input name="phone" required placeholder="+2547..." value="<?= e($old['phone']) ?>">
      </label>
      <div class="row">
        <label>Password<input type="password" name="password" required minlength="6"></label>
        <label>Confirm<input type="password" name="confirm" required minlength="6"></label>
      </div>
      <button class="btn btn-primary big full" type="submit">Create account</button>
    </form>
    <p class="muted center">Already have one? <a href="<?= base_url('pages/login.php') ?>">Log in</a></p>
  </div>
</div>
</body></html>
