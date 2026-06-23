<?php
/** Services index (/services). */
$services = services();
$meta = [
    'title'       => 'Exterior Cleaning Services in Asheville, NC',
    'description' => 'Soft washing, roof washing, driveway & concrete cleaning, and gutter brightening across the Asheville area. Free estimates — call ' . BUSINESS['phone'] . '.',
    'canonical'   => canonical(url_services()),
];
$breadcrumbs = ['Home' => url_home(), 'Services' => url_services()];
$page_schema = schema_breadcrumbs($breadcrumbs);
$active = url_services();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section>
  <div class="wrap">
    <p class="eyebrow">What we clean</p>
    <h1>Exterior cleaning services in Asheville</h1>
    <p class="lead">We use <?= e(BUSINESS['edge']) ?>. House Soft Washing is our lead service across every area we serve.</p>
    <div class="grid grid-3" style="margin-top:30px">
      <?php foreach ($services as $slug => $svc): ?>
        <article class="card">
          <a class="thumb" href="<?= e(url_service($slug)) ?>"><img src="<?= e(asset($svc['photos'][0])) ?>" alt="<?= e($svc['name']) ?>" loading="lazy"></a>
          <div class="body">
            <div style="margin-bottom:8px">
              <?php if ($svc['role'] === 'lead'): ?><span class="badge badge-lead">Lead service</span>
              <?php elseif ($svc['role'] === 'add-on'): ?><span class="badge badge-add">Add-on</span><?php endif; ?>
            </div>
            <h3><a href="<?= e(url_service($slug)) ?>" style="color:var(--navy)"><?= e($svc['name']) ?></a></h3>
            <p class="muted"><?= e($svc['short']) ?></p>
            <p class="muted" style="flex:1"><strong style="color:var(--navy)">Why us:</strong> <?= e($svc['why']) ?></p>
            <p class="price"><?= e($svc['price']) ?></p>
            <p style="margin:10px 0 0"><a class="btn btn-primary" href="<?= e(url_service($slug)) ?>">See areas &amp; details →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
