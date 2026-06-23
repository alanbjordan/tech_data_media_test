<?php
/** Service hub (/services/<service>) — lists the areas this service covers. */
$svc = services()[$serviceSlug];
$areas = areas();

$title = $svc['name'] . ' — Asheville Area, NC';
$desc  = $svc['short'] . ' Serving ' . implode(', ', array_map(fn($a) => $a['name'], $areas)) . '. Call ' . BUSINESS['phone'] . '.';
$breadcrumbs = ['Home' => url_home(), 'Services' => url_services(), $svc['name'] => url_service($serviceSlug)];

$meta = [
    'title' => $title, 'description' => $desc,
    'canonical' => canonical(url_service($serviceSlug)),
    'og_image' => asset_url($svc['photos'][0]),
];
$page_schema = schema_breadcrumbs($breadcrumbs);
$active = url_services();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section class="hero" style="background:linear-gradient(120deg,rgba(8,22,33,.9),rgba(14,34,51,.74)),url('<?= e(asset($svc['photos'][0])) ?>') center/cover">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)">
      <?php if ($svc['role'] === 'lead'): ?>Our lead service<?php elseif ($svc['role'] === 'add-on'): ?>Add-on service<?php else: ?>Exterior cleaning<?php endif; ?>
    </p>
    <h1 style="color:#fff;max-width:20ch"><?= e($svc['name']) ?> across the Asheville area</h1>
    <p class="lead" style="color:#d7e6ee;max-width:60ch"><?= e($svc['short']) ?></p>
    <p style="font-weight:700;color:var(--aqua2);font-size:1.1rem"><?= e($svc['price']) ?></p>
    <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
  </div>
</section>

<section>
  <div class="wrap narrow">
    <h2>What it is</h2>
    <p class="lead" style="color:var(--ink)"><?= e($svc['description']) ?></p>
    <h2 style="margin-top:1.3em">Why Summit for this</h2>
    <p style="color:var(--ink)"><?= e($svc['why']) ?></p>
  </div>
</section>

<section style="background:var(--soft)">
  <div class="wrap">
    <h2>Where we offer <?= e($svc['name']) ?></h2>
    <p class="lead">Pick your area for local details and a free estimate:</p>
    <div class="grid grid-3" style="margin-top:22px">
      <?php foreach ($areas as $aslug => $a): ?>
        <article class="card"><div class="body">
          <h3><a href="<?= e(url_service_area($serviceSlug, $aslug)) ?>" style="color:var(--navy)"><?= e($svc['name']) ?> in <?= e($a['name']) ?></a></h3>
          <p class="muted" style="flex:1"><?= e($a['blurb']) ?></p>
          <p style="margin:6px 0 0"><a href="<?= e(url_service_area($serviceSlug, $aslug)) ?>"><?= e($a['name']) ?> details →</a></p>
        </div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
