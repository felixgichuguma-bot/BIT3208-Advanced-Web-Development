<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();

$page = 'orders';
$pageTitle = 'My orders — AquaPure';
require __DIR__ . '/../includes/header.php';
?>

<section class="order-section">
  <div class="order-card reveal" style="max-width:900px">
    <h1>My orders</h1>
    <?php if (!$orders): ?>
      <p class="muted">You haven't placed any orders yet.</p>
      <a class="btn btn-primary" href="<?= base_url('pages/order.php') ?>">Place your first order</a>
    <?php else: ?>
      <table class="orders-table">
        <thead><tr><th>#</th><th>Litres</th><th>Total</th><th>Payment</th><th>Status</th><th>Address</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
          <tr>
            <td>#<?= (int)$o['id'] ?></td>
            <td><?= (int)$o['litres'] ?> L</td>
            <td>KSh <?= (int)$o['total_ksh'] ?></td>
            <td><?= e($o['payment_method']) ?></td>
            <td><span class="status status-<?= strtolower(str_replace(' ','-',$o['status'])) ?>"><?= e($o['status']) ?></span></td>
            <td><?= e($o['address']) ?></td>
            <td><?= e(date('d M Y, H:i', strtotime($o['created_at']))) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
