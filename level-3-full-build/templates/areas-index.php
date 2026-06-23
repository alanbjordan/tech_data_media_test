<?php
/** Areas index (/areas) — every area served, linking to the lead service page. */
$areas = areas();
$meta = [
    'title'       => 'Areas We Serve | ' . BUSINESS['short'],
    'description' => 'Soft washing and exterior cleaning across ' . implode(', ', array_map(fn($a) => $a['name'], $areas)) . ' (' . BUSINESS['counties'] . '). Free estimates — call ' . BUSINESS['phone'] . '.',
    'canonical'   => canonical(url_areas()),
];
$breadcrumbs = ['Home' => url_home(), 'Areas' => url_areas()];
$page_schema = schema_breadcrumbs($breadcrumbs);
$active = url_areas();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section>
  <div class="wrap">
    <p class="eyebrow">Where we work</p>
    <h1>Areas we serve around Asheville</h1>
    <p class="lead">Based in <?= e(BUSINESS['city'] . ', ' . BUSINESS['state']) ?>, covering a <?= e(BUSINESS['radius']) ?> across <?= e(BUSINESS['counties']) ?>.</p>
    <div class="grid grid-3" style="margin-top:28px">
      <?php foreach ($areas as $aslug => $a): ?>
        <article class="card">
          <a class="thumb" href="<?= e(url_service_area('house-soft-washing', $aslug)) ?>"><img src="<?= e(asset($a['photo'])) ?>" alt="<?= e($a['name']) ?>, NC" loading="lazy"></a>
          <div class="body">
            <h3><a href="<?= e(url_service_area('house-soft-washing', $aslug)) ?>" style="color:var(--navy)"><?= e($a['name']) ?></a> <span class="muted" style="font-weight:600;font-size:.82rem">· <?= e($a['county']) ?></span></h3>
            <p class="muted" style="flex:1"><?= e($a['blurb']) ?></p>
            <p class="muted" style="font-size:.85rem">Neighborhoods: <?= e(implode(', ', array_slice($a['neighborhoods'], 0, 4))) ?></p>
            <p style="margin:6px 0 0"><a href="<?= e(url_service_area('house-soft-washing', $aslug)) ?>">Soft washing in <?= e($a['name']) ?> →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
