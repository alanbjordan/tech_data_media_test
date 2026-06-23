<?php
/**
 * Services hub — lists ALL services by looping the data array.
 * No hand-typed list: add a service to data/services.php and it shows up here.
 */
require_once __DIR__ . '/../includes/config.php';
$services = require __DIR__ . '/../data/services.php';

$page_title = 'Exterior Cleaning Services in Asheville, NC | ' . BUSINESS['short'];
$page_desc  = 'Soft washing, roof washing, driveway & concrete cleaning, and gutter brightening across ' . implode(', ', BUSINESS['areas']) . '. Free estimates — call ' . BUSINESS['phone'] . '.';
$active     = '/services/';
require __DIR__ . '/../includes/header.php';
?>

<section>
  <div class="wrap">
    <p class="eyebrow">What we clean</p>
    <h1>Exterior cleaning services in Asheville</h1>
    <p class="lead"><?= e(BUSINESS['edge']) ?></p>

    <div class="grid grid-3" style="margin-top:30px">
      <?php foreach ($services as $slug => $svc): ?>
        <article class="card">
          <div class="thumb"><img src="<?= e(photo($svc['photos'][0])) ?>" alt="<?= e($svc['name']) ?>" loading="lazy"></div>
          <div class="body">
            <div style="margin-bottom:8px">
              <?php if ($svc['role'] === 'lead'): ?><span class="badge badge-lead">Lead service</span>
              <?php elseif ($svc['role'] === 'add-on'): ?><span class="badge badge-add">Add-on</span><?php endif; ?>
            </div>
            <h3><?= e($svc['name']) ?></h3>
            <p class="muted"><?= e($svc['tagline']) ?></p>
            <p class="muted" style="flex:1"><strong style="color:var(--navy)">Why us:</strong> <?= e($svc['why']) ?></p>
            <p class="price"><?= e($svc['price']) ?></p>
            <p style="margin:10px 0 0"><a class="btn btn-primary" href="/services/service-template.php?service=<?= e($slug) ?>">See <?= e($svc['name']) ?> →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
