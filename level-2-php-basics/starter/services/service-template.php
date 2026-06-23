<?php
/**
 * ONE template that renders ANY service page from data/services.php.
 * There are no per-service page files — each service is ?service=<slug>.
 * Unknown slug => a graceful 404.
 */
require_once __DIR__ . '/../includes/config.php';
$services = require __DIR__ . '/../data/services.php';

$slug = $_GET['service'] ?? '';

// ---- 404 for an unknown (or missing) service slug ----
if (!isset($services[$slug])) {
    http_response_code(404);
    $page_title = 'Service not found | ' . BUSINESS['short'];
    $page_desc  = 'That service could not be found. See all of our exterior cleaning services.';
    require __DIR__ . '/../includes/header.php';
    ?>
    <section>
      <div class="wrap">
        <h1>We couldn't find that service</h1>
        <p class="lead">The service you're looking for doesn't exist. Here's everything we offer:</p>
        <p style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px">
          <a class="btn btn-primary" href="/services/">View all services</a>
          <a class="btn btn-dark" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
        </p>
      </div>
    </section>
    <?php
    require __DIR__ . '/../includes/footer.php';
    exit;
}

$svc = $services[$slug];

// "Other services" = everything except the one being viewed.
$others = array_filter($services, fn($k) => $k !== $slug, ARRAY_FILTER_USE_KEY);

$page_title = $svc['name'] . ' in Asheville, NC | ' . BUSINESS['short'];
$page_desc  = $svc['tagline'];
$active     = '/services/';
require __DIR__ . '/../includes/header.php';
?>

<!-- SERVICE HERO -->
<section style="background:linear-gradient(120deg,rgba(8,22,33,.9),rgba(14,34,51,.74)),url('<?= e(photo($svc['photos'][0])) ?>') center/cover;color:#fff">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)">
      <a href="/services/" style="color:var(--aqua2)">Services</a> ›
      <?php if ($svc['role'] === 'lead'): ?>Lead service<?php elseif ($svc['role'] === 'add-on'): ?>Add-on service<?php else: ?>Exterior cleaning<?php endif; ?>
    </p>
    <h1 style="color:#fff;max-width:20ch"><?= e($svc['name']) ?> in <?= e(BUSINESS['city']) ?>, <?= e(BUSINESS['state']) ?></h1>
    <p class="lead" style="color:#d7e6ee"><?= e($svc['tagline']) ?></p>
    <p style="font-weight:700;color:var(--aqua2);font-size:1.1rem"><?= e($svc['price']) ?></p>
    <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Get a free estimate</a>
  </div>
</section>

<!-- DETAIL -->
<section>
  <div class="wrap" style="max-width:760px">
    <h2>What it is</h2>
    <p class="lead" style="max-width:none;color:var(--ink)"><?= e($svc['description']) ?></p>
    <h2 style="margin-top:1.4em">Why Summit for this</h2>
    <p class="lead" style="max-width:none;color:var(--ink)"><?= e($svc['why']) ?></p>
    <p class="muted">Pricing: <strong style="color:var(--navy)"><?= e($svc['price']) ?></strong> · Insured · Free estimates · Serving <?= e(implode(', ', BUSINESS['areas'])) ?>.</p>
  </div>
</section>

<!-- GALLERY (this service's local photos) -->
<section style="background:var(--soft)">
  <div class="wrap">
    <h2>Recent <?= e($svc['name']) ?> work</h2>
    <div class="gallery" style="margin-top:22px">
      <?php foreach ($svc['photos'] as $i => $p): ?>
        <img src="<?= e(photo($p)) ?>" alt="<?= e($svc['name']) ?> result <?= (int)$i + 1 ?> in <?= e(BUSINESS['city']) ?>, <?= e(BUSINESS['state']) ?>" loading="lazy">
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- OTHER SERVICES (looped) -->
<section>
  <div class="wrap">
    <h2>Other services</h2>
    <div class="grid grid-3" style="margin-top:22px">
      <?php foreach ($others as $oslug => $o): ?>
        <article class="card">
          <div class="thumb"><img src="<?= e(photo($o['photos'][0])) ?>" alt="<?= e($o['name']) ?>" loading="lazy"></div>
          <div class="body">
            <h3><?= e($o['name']) ?></h3>
            <p class="muted" style="flex:1"><?= e($o['tagline']) ?></p>
            <p style="margin:6px 0 0"><a href="/services/service-template.php?service=<?= e($oslug) ?>">Learn more →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(120deg,var(--aqua),var(--aqua2));color:#06222a;text-align:center">
  <div class="wrap">
    <h2 style="color:#06222a">Ready for <?= e($svc['name']) ?>?</h2>
    <p class="lead" style="color:#06343d;margin-inline:auto">Free estimate, no upsell. Mike usually picks up.</p>
    <a class="btn btn-dark" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
