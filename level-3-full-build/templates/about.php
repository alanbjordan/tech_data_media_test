<?php
/** About (/about). */
$meta = [
    'title'       => 'About ' . BUSINESS['short'] . ' | Asheville, NC',
    'description' => 'Owner Mike Reyes has cleaned Asheville-area homes the careful way for ' . BUSINESS['years'] . ' years — the right pressure and detergent for every surface.',
    'canonical'   => canonical(url_about()),
];
$breadcrumbs = ['Home' => url_home(), 'About' => url_about()];
$page_schema = schema_breadcrumbs($breadcrumbs);
$active = url_about();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>
<section>
  <div class="wrap narrow">
    <p class="eyebrow">Why Summit</p>
    <h1>It's not about more pressure. It's about the right pressure.</h1>
    <p class="lead" style="color:var(--ink)">Owner <?= e(BUSINESS['owner']) ?> has spent <?= e(BUSINESS['years']) ?> years cleaning homes around <?= e(BUSINESS['city']) ?> the careful way. Older homes under heavy tree canopy grow algae fast on north-facing siding and shaded roofs — we lift it with low pressure and the correct detergent, so the finish lasts instead of cracking.</p>
    <div class="grid grid-2" style="margin-top:18px">
      <?php foreach ([
        ['Siding never cracks','Detergent does the work at low pressure — not a high-pressure blast.'],
        ['Roof warranties stay intact','We never walk or pressure-wash a roof.'],
        ['Results that last 2–3x longer','Done right, a wash holds up far longer than a quick power-wash.'],
        ['Plant-safe & tidy','We pre-wet landscaping and use plant-safe dilutions.'],
      ] as [$t,$d]): ?>
        <div class="card"><div class="body"><h3 style="color:var(--navy)">✓ <?= e($t) ?></h3><p class="muted" style="margin:0"><?= e($d) ?></p></div></div>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:20px"><a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a></p>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
