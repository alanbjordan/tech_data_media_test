<?php
/**
 * About page. Static content, shared header/footer includes.
 */
require_once __DIR__ . '/includes/config.php';

$page_title = 'About ' . BUSINESS['short'] . ' | Soft Washing in Asheville, NC';
$page_desc  = 'Owner Mike Reyes has cleaned Asheville-area homes the careful way for ' . BUSINESS['years'] . ' years — the right pressure and detergent for every surface.';
$active     = '/about.php';
require __DIR__ . '/includes/header.php';
?>

<section>
  <div class="wrap" style="max-width:820px">
    <p class="eyebrow">Why Summit</p>
    <h1>It's not about more pressure. It's about the right pressure.</h1>
    <p class="lead" style="max-width:none;color:var(--ink)">
      Owner <?= e(BUSINESS['owner']) ?> has spent <?= e(BUSINESS['years']) ?> years cleaning homes around <?= e(BUSINESS['city']) ?> the careful way.
      Older houses under heavy tree canopy grow algae fast on north-facing siding and shaded roofs — we lift it with low pressure and the correct detergent, so the finish lasts instead of cracking.
    </p>

    <div class="grid grid-2" style="margin-top:18px">
      <?php
      $edges = [
          ['Siding never cracks', 'Detergent does the work at low pressure — not a high-pressure blast.'],
          ['Roof warranties stay intact', 'We never walk or pressure-wash a roof.'],
          ['Results that last 2–3x longer', 'Done right, a wash holds up far longer than a quick power-wash.'],
          ['Plant-safe & tidy', 'We pre-wet landscaping and use plant-safe dilutions.'],
      ];
      foreach ($edges as [$t, $d]): ?>
        <div class="card"><div class="body">
          <h3 style="color:var(--navy)">✓ <?= e($t) ?></h3>
          <p class="muted" style="margin:0"><?= e($d) ?></p>
        </div></div>
      <?php endforeach; ?>
    </div>

    <h2 style="margin-top:1.6em">Serving the Asheville area</h2>
    <p class="lead" style="max-width:none;color:var(--ink)">Based in <?= e(BUSINESS['city'] . ', ' . BUSINESS['state']) ?>, covering <?= e(BUSINESS['radius']) ?> across <?= e(implode(', ', BUSINESS['areas'])) ?>. Insured, free estimates, and <?= e(BUSINESS['payments']) ?> accepted.</p>
    <p style="margin-top:18px"><a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a></p>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
