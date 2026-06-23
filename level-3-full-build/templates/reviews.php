<?php
/** Reviews (/reviews). */
$agg = reviews()['aggregate'];
$meta = [
    'title'       => 'Reviews | ' . BUSINESS['short'] . ' · Asheville, NC',
    'description' => $agg['rating'] . '★ from ' . $agg['count'] . ' Google reviews. What Asheville-area homeowners say about Summit Exterior Cleaning. Free estimates — call ' . BUSINESS['phone'] . '.',
    'canonical'   => canonical(url_reviews()),
];
$breadcrumbs = ['Home' => url_home(), 'Reviews' => url_reviews()];
$page_schema = schema_breadcrumbs($breadcrumbs);
$active = url_reviews();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>
<section>
  <div class="wrap">
    <p class="eyebrow"><?= e($agg['rating']) ?>★ from <?= e($agg['count']) ?> Google reviews</p>
    <h1>What Asheville-area homeowners say</h1>
    <p class="lead">Insured, <?= e(BUSINESS['years']) ?> years in business, and a name people pass to their neighbors.</p>
    <div class="grid grid-2" style="margin-top:26px">
      <?php foreach (reviews()['featured'] as $r): ?>
        <div class="card"><div class="body">
          <div class="stars">★★★★★</div>
          <p style="color:var(--ink);flex:1">“<?= e($r['quote']) ?>”</p>
          <div style="font-weight:700;color:var(--navy)"><?= e($r['name']) ?></div>
          <div class="muted" style="font-size:.85rem"><?= e(areas()[$r['area']]['name'] . ' · ' . services()[$r['service']]['name']) ?></div>
        </div></div>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:24px"><a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a></p>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
