<?php
/**
 * THE money page — one template renders every /services/<service>/<area>.
 * Indexing is data-driven: combos not in data/index_map.php render with
 * noindex,follow. Copy is remixed from service + area data so each page reads
 * genuinely local, not "we serve [area]" filler.
 *
 * Expects: $serviceSlug, $areaSlug (set by the front controller).
 */
$svc  = services()[$serviceSlug];
$area = areas()[$areaSlug];
$indexable = is_indexable($serviceSlug, $areaSlug);

// pick the most relevant featured review
$review = null;
foreach (reviews()['featured'] as $r) {
    if ($r['service'] === $serviceSlug && $r['area'] === $areaSlug) { $review = $r; break; }
}
if (!$review) foreach (reviews()['featured'] as $r) { if ($r['service'] === $serviceSlug) { $review = $r; break; } }
if (!$review) $review = reviews()['featured'][0];

$faqList = faqs_for($serviceSlug, 4);

$title = $svc['name'] . ' in ' . $area['name'] . ', NC';
$desc  = $svc['name'] . ' in ' . $area['name'] . ' — ' . $svc['short'] . ' Insured, free estimates. Call ' . BUSINESS['phone'] . '.';

$breadcrumbs = [
    'Home'        => url_home(),
    'Services'    => url_services(),
    $svc['name']  => url_service($serviceSlug),
    $area['name'] => url_service_area($serviceSlug, $areaSlug),
];

$meta = [
    'title'       => $title,
    'description' => $desc,
    'canonical'   => canonical(url_service_area($serviceSlug, $areaSlug)),
    'robots'      => $indexable ? 'index, follow' : 'noindex, follow',
    'og_image'    => asset_url($svc['photos'][0]),
];
$page_schema = schema_breadcrumbs($breadcrumbs) . "\n"
             . schema_service($svc, $area) . "\n"
             . schema_faqpage($faqList);
$active = url_services();

require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section class="hero" style="background:linear-gradient(120deg,rgba(8,22,33,.9),rgba(14,34,51,.74)),url('<?= e(asset($svc['photos'][0])) ?>') center/cover">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)"><?= e($area['name'] . ', ' . BUSINESS['state'] . ' · ' . $area['county']) ?></p>
    <h1 style="color:#fff;max-width:22ch"><?= e($svc['name']) ?> in <?= e($area['name']) ?>, NC</h1>
    <p class="lead" style="color:#d7e6ee;max-width:60ch"><?= e($svc['short']) ?></p>
    <p style="font-weight:700;color:var(--aqua2);font-size:1.1rem"><?= e($svc['price']) ?> · Insured · Free estimates</p>
    <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
  </div>
</section>

<?php if (!$indexable): ?>
<div class="wrap" style="padding-top:14px"><p class="notice">This page is set to <code>noindex, follow</code> — it renders for visitors and internal links, but isn't in the sitemap (selective indexing, driven from <code>data/index_map.php</code>).</p></div>
<?php endif; ?>

<section>
  <div class="wrap narrow">
    <h2><?= e($svc['name']) ?> for <?= e($area['name']) ?> homes</h2>
    <p class="lead" style="color:var(--ink)"><?= e($svc['description']) ?></p>
    <p style="color:var(--ink)"><?= e($area['local']) ?></p>

    <h2 style="margin-top:1.5em">Why <?= e($area['name']) ?> homeowners call Summit</h2>
    <p style="color:var(--ink)"><?= e($svc['why']) ?> In <?= e($area['name']) ?> specifically, <?= e($area['climate_note']) ?> — so getting the method right matters more here than most places.</p>
    <ul class="checklist" style="margin-top:10px">
      <?php foreach ($svc['benefits'] as $b): ?><li><span class="tick">✓</span><span><?= e($b) ?></span></li><?php endforeach; ?>
    </ul>

    <h2 style="margin-top:1.5em">What we see on <?= e($area['name']) ?> properties</h2>
    <p style="color:var(--ink)">Around <?= e($area['landmarks']) ?>, the issues we get called for most:</p>
    <ul class="checklist" style="margin-top:10px">
      <?php foreach ($svc['symptoms'] as $s): ?><li><span class="tick">•</span><span><?= e(ucfirst($s)) ?></span></li><?php endforeach; ?>
    </ul>

    <h2 style="margin-top:1.5em">How the job goes</h2>
    <ol style="color:var(--ink);padding-left:1.1em">
      <?php foreach ($svc['process'] as $step): ?><li style="margin-bottom:6px"><?= e($step) ?></li><?php endforeach; ?>
    </ol>

    <?php if ($review): ?>
    <blockquote style="margin:1.6em 0;padding:18px 22px;background:var(--soft);border-left:4px solid var(--aqua);border-radius:8px">
      <div class="stars">★★★★★</div>
      <p style="margin:.3em 0;color:var(--ink)">“<?= e($review['quote']) ?>”</p>
      <footer class="muted">— <?= e($review['name'] . ', ' . areas()[$review['area']]['name']) ?></footer>
    </blockquote>
    <?php endif; ?>

    <div style="background:var(--navy);color:#fff;border-radius:var(--radius);padding:24px;margin-top:1.4em;text-align:center">
      <h2 style="color:#fff">Get a free <?= e($svc['name']) ?> estimate in <?= e($area['name']) ?></h2>
      <p style="color:#d7e6ee">No upsell, no pressure — Mike usually picks up.</p>
      <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
    </div>
  </div>
</section>

<section style="background:var(--soft)">
  <div class="wrap narrow">
    <h2><?= e($area['name']) ?> <?= e($svc['name']) ?> — questions we hear</h2>
    <?php foreach ($faqList as $f): ?>
      <h3 style="margin-top:1em"><?= e($f['q']) ?></h3>
      <p style="color:var(--ink)"><?= e($f['a']) ?></p>
    <?php endforeach; ?>
  </div>
</section>

<?php
// related links: same service in other areas (indexable first) + other services in this area
$otherAreas = array_filter(array_keys(areas()), fn($a) => $a !== $areaSlug);
$otherServices = array_filter(array_keys(services()), fn($s) => $s !== $serviceSlug);
?>
<section>
  <div class="wrap">
    <h2><?= e($svc['name']) ?> in nearby areas</h2>
    <div class="grid grid-3" style="margin-top:18px">
      <?php foreach ($otherAreas as $aslug): ?>
        <article class="card"><div class="body">
          <h3><a href="<?= e(url_service_area($serviceSlug, $aslug)) ?>" style="color:var(--navy)"><?= e($svc['name']) ?> in <?= e(areas()[$aslug]['name']) ?></a></h3>
          <p class="muted" style="flex:1"><?= e(areas()[$aslug]['blurb']) ?></p>
        </div></article>
      <?php endforeach; ?>
    </div>

    <h2 style="margin-top:2em">Other services in <?= e($area['name']) ?></h2>
    <div class="grid grid-3" style="margin-top:18px">
      <?php foreach ($otherServices as $sslug): ?>
        <article class="card"><div class="body">
          <h3><a href="<?= e(url_service_area($sslug, $areaSlug)) ?>" style="color:var(--navy)"><?= e(services()[$sslug]['name']) ?> in <?= e($area['name']) ?></a></h3>
          <p class="muted" style="flex:1"><?= e(services()[$sslug]['short']) ?></p>
        </div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
