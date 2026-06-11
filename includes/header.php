<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
$page = $page ?? 'home';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'AquaPure — Clean Water, Delivered.') ?></title>
<meta name="description" content="Order pure, safe drinking water online. Free 24-hour delivery. KSh 10 per litre.">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="page-<?= e($page) ?>">
<header class="site-nav">
  <a class="brand" href="<?= base_url('index.php') ?>">
    <span class="drop"></span> AquaPure
  </a>
  <nav>
    <a href="<?= base_url('index.php') ?>#services">Services</a>
    <a href="<?= base_url('index.php') ?>#why">Why us</a>
    <?php if ($user): ?>
      <a href="<?= base_url('pages/order.php') ?>">Order</a>
      <a href="<?= base_url('pages/my-orders.php') ?>">My orders</a>
      <a href="<?= base_url('pages/logout.php') ?>" class="btn btn-outline">Logout</a>
    <?php else: ?>
      <a href="<?= base_url('pages/login.php') ?>">Login</a>
      <a href="<?= base_url('pages/signup.php') ?>" class="btn btn-primary">Sign up</a>
    <?php endif; ?>
  </nav>
</header>
