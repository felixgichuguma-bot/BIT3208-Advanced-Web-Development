<?php
$page = 'home';
$pageTitle = 'AquaPure — Clean Water Delivered in 24 Hours';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
  <div class="hero-slides">
    <div class="slide active" style="background-image:url('<?= base_url('assets/images/hero1.jpg') ?>')"></div>
    <div class="slide" style="background-image:url('<?= base_url('assets/images/hero2.jpg') ?>')"></div>
    <div class="slide" style="background-image:url('<?= base_url('assets/images/hero3.jpg') ?>')"></div>
  </div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <p class="eyebrow fade-in">Pure. Safe. Delivered.</p>
    <h1 class="fade-in delay-1">
      Clean drinking water<br>
      <span class="accent">at your doorstep — in 24 hours.</span>
    </h1>
    <p class="lead fade-in delay-2">
      Hydrate your home and office with AquaPure.
      <strong>Just KSh 10 per litre.</strong> Free delivery within 24 hours, every order.
    </p>
    <div class="cta-row fade-in delay-3">
      <?php if ($user): ?>
        <a class="btn btn-primary big" href="<?= base_url('pages/order.php') ?>">Order Now</a>
      <?php else: ?>
        <a class="btn btn-primary big" href="<?= base_url('pages/signup.php') ?>">Get Started</a>
        <a class="btn btn-ghost big" href="<?= base_url('pages/login.php') ?>">I already have an account</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="scroll-cue"></div>
</section>

<section id="services" class="services">
  <h2 class="section-title">What we offer</h2>
  <p class="section-sub">Everything you need for hydration — without the hassle.</p>
  <div class="cards">
    <article class="card reveal">
      <div class="icon">🚚</div>
      <h3>FREE 24-Hour Delivery</h3>
      <p>Place your order today, get it tomorrow. Zero delivery fees, always.</p>
    </article>
    <article class="card reveal">
      <div class="icon">💧</div>
      <h3>100% Clean Water</h3>
      <p>Triple-filtered, UV-treated, lab-tested. Safe for the whole family.</p>
    </article>
    <article class="card reveal">
      <div class="icon">💰</div>
      <h3>Only KSh 10 / Litre</h3>
      <p>Transparent pricing. No hidden charges. The more you order, the more you save.</p>
    </article>
    <article class="card reveal">
      <div class="icon">📞</div>
      <h3>24/7 Customer Support</h3>
      <p>We're here any time — call, chat, or text. Real humans, fast answers.</p>
    </article>
  </div>
</section>

<section id="why" class="why">
  <div class="why-inner">
    <h2>Your health deserves better than tap water.</h2>
    <p>
      Every drop you drink shapes your day. Don't compromise — join thousands of Kenyans
      who trust AquaPure for water that's actually <em>pure</em>. Order once, and you'll
      wonder how you ever lived without us.
    </p>
    <a class="btn btn-primary big" href="<?= base_url($user ? 'pages/order.php' : 'pages/signup.php') ?>">
      <?= $user ? 'Place an Order' : 'Start in 30 seconds' ?>
    </a>
  </div>
</section>

<section class="stats">
  <div class="stat reveal"><div class="num" data-target="12000">0</div><div>Litres delivered</div></div>
  <div class="stat reveal"><div class="num" data-target="2500">0</div><div>Happy customers</div></div>
  <div class="stat reveal"><div class="num" data-target="24">0</div><div>Hour delivery</div></div>
  <div class="stat reveal"><div class="num" data-target="100">0</div><div>% pure</div></div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
