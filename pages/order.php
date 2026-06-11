<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_login();

$PRICE = 10; // KSh per litre
$success = null;
$errors = [];
$old = ['litres'=>1,'contact'=>'','address'=>'','payment_method'=>'Mpesa'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['litres']  = (int)($_POST['litres'] ?? 0);
    $old['contact'] = trim($_POST['contact'] ?? '');
    $old['address'] = trim($_POST['address'] ?? '');
    $old['payment_method'] = $_POST['payment_method'] ?? '';

    if ($old['litres'] < 1 || $old['litres'] > 10000) $errors[] = 'Enter litres between 1 and 10,000.';
    if (!preg_match('/^[0-9+ ]{7,20}$/', $old['contact'])) $errors[] = 'Enter a valid contact number.';
    if ($old['address'] === '' || strlen($old['address']) > 255) $errors[] = 'Enter a delivery address.';
    if (!in_array($old['payment_method'], ['Mpesa','Cash on Delivery','Card'], true)) $errors[] = 'Choose a payment method.';

    if (!$errors) {
        $total = $old['litres'] * $PRICE;
        $stmt = $pdo->prepare('INSERT INTO orders (user_id,litres,price_per_litre,total_ksh,contact,address,payment_method) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute([$_SESSION['user_id'], $old['litres'], $PRICE, $total, $old['contact'], $old['address'], $old['payment_method']]);
        $success = "Order placed! Total: KSh $total. We'll deliver within 24 hours.";
        $old = ['litres'=>1,'contact'=>'','address'=>'','payment_method'=>'Mpesa'];
    }
}

$page = 'order';
$pageTitle = 'Place an order — AquaPure';
require __DIR__ . '/../includes/header.php';
?>

<section class="order-section">
  <div class="order-card reveal">
    <h1>Order pure water 💧</h1>
    <p class="muted">KSh <?= $PRICE ?> per litre · Free delivery within 24 hours</p>

    <?php if ($success): ?>
      <div class="alert success"><?= e($success) ?>
        <div style="margin-top:.6rem"><a class="btn btn-primary" href="<?= base_url('pages/my-orders.php') ?>">View my orders</a></div>
      </div>
    <?php endif; ?>
    <?php if ($errors): ?>
      <div class="alert"><?php foreach ($errors as $err) echo '<div>• '.e($err).'</div>'; ?></div>
    <?php endif; ?>

    <form method="post" id="orderForm">
      <label>Litres
        <input type="number" name="litres" id="litres" min="1" max="10000" required value="<?= (int)$old['litres'] ?>">
      </label>
      <div class="total-box">
        <span>Total</span>
        <strong>KSh <span id="total"><?= (int)$old['litres'] * $PRICE ?></span></strong>
      </div>
      <label>Contact (phone)
        <input name="contact" required placeholder="+2547..." value="<?= e($old['contact']) ?>">
      </label>
      <label>Delivery address
        <textarea name="address" required rows="3" placeholder="House no, street, area, city"><?= e($old['address']) ?></textarea>
      </label>
      <label>Payment method
        <select name="payment_method" required>
          <?php foreach (['Mpesa','Cash on Delivery','Card'] as $pm): ?>
            <option <?= $old['payment_method']===$pm?'selected':'' ?>><?= $pm ?></option>
          <?php endforeach; ?>
        </select>
      </label>
      <button class="btn btn-primary big full" type="submit">Place order</button>
    </form>
  </div>
</section>

<script>
  const price = <?= $PRICE ?>;
  const l = document.getElementById('litres');
  const t = document.getElementById('total');
  l.addEventListener('input', () => t.textContent = Math.max(0, parseInt(l.value||0,10)) * price);
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
