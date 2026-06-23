<?php
/** Homepage. */
$services = services();
$areas    = areas();
$lead     = $services['house-soft-washing'];

$meta = [
    'title'       => 'Pressure Washing Asheville NC | ' . BUSINESS['short'],
    'description' => 'Soft washing & pressure washing in Asheville, NC. ' . ucfirst(BUSINESS['edge']) . '. Insured, ' . reviews()['aggregate']['rating'] . '★, free estimates — call ' . BUSINESS['phone'] . '.',
    'canonical'   => canonical(url_home()),
    'og_image'    => asset_url($lead['photos'][0]),
];
$active = url_home();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>

<section class="hero" style="background:linear-gradient(120deg,rgba(8,22,33,.92),rgba(14,34,51,.78)),url('<?= e(asset($lead['photos'][0])) ?>') center/cover">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)">Soft Washing · <?= e(BUSINESS['city'] . ', ' . BUSINESS['state']) ?></p>
    <h1 style="color:#fff;max-width:18ch">House Soft Washing that strips years of algae — without cracking your siding</h1>
    <p class="lead" style="color:#d7e6ee;max-width:56ch">We use <?= e(BUSINESS['edge']) ?>.</p>
    <p><span class="stars">★★★★★</span> <span style="color:#eaf5f8"><?= e(reviews()['aggregate']['rating']) ?> from <?= e(reviews()['aggregate']['count']) ?> Google reviews · <?= e(BUSINESS['years']) ?> years · Insured · Free estimates</span></p>
    <p style="margin-top:22px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
      <a class="btn btn-ghost" href="<?= e(url_services()) ?>">View services</a>
    </p>
  </div>
</section>

<section style="background:var(--navy-deep);color:#fff;padding:0">
  <div class="wrap grid" style="grid-template-columns:repeat(4,1fr);gap:1px;background:rgba(255,255,255,.08)">
    <?php foreach ([[BUSINESS['years'],'Years in business'],[reviews()['aggregate']['rating'].'★',reviews()['aggregate']['count'].' Google reviews'],['30 mi','Radius from Asheville'],['Free','No-pressure estimates']] as [$n,$l]): ?>
      <div style="background:var(--navy-deep);padding:24px 14px;text-align:center">
        <div style="font-size:1.6rem;font-weight:800;color:var(--aqua2)"><?= e($n) ?></div>
        <div style="font-size:.8rem;color:#b9cdd9"><?= e($l) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section style="background:var(--soft)">
  <div class="wrap">
    <p class="eyebrow">What we clean</p>
    <h2>Our services</h2>
    <p class="lead">We lead with House Soft Washing — it's where the low-pressure method matters most. Roof and concrete are strong follow-ons; gutter brightening is an easy add-on.</p>
    <div class="grid grid-3" style="margin-top:28px">
      <?php foreach ($services as $slug => $svc): ?>
        <article class="card">
          <a href="<?= e(url_service($slug)) ?>" class="thumb"><img src="<?= e(asset($svc['photos'][0])) ?>" alt="<?= e($svc['name']) ?> in <?= e(BUSINESS['city']) ?>, <?= e(BUSINESS['state']) ?>" loading="lazy"></a>
          <div class="body">
            <div style="margin-bottom:8px">
              <?php if ($svc['role'] === 'lead'): ?><span class="badge badge-lead">Lead service</span>
              <?php elseif ($svc['role'] === 'add-on'): ?><span class="badge badge-add">Add-on</span><?php endif; ?>
            </div>
            <h3><a href="<?= e(url_service($slug)) ?>" style="color:var(--navy)"><?= e($svc['name']) ?></a></h3>
            <p class="muted" style="flex:1"><?= e($svc['short']) ?></p>
            <p class="price"><?= e($svc['price']) ?></p>
            <p style="margin:6px 0 0"><a href="<?= e(url_service($slug)) ?>">Where we offer it →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section>
  <div class="wrap">
    <p class="eyebrow">Where we work</p>
    <h2>House soft washing across the Asheville area</h2>
    <p class="lead">Local crews, local knowledge. Pick your town:</p>
    <div class="grid grid-3" style="margin-top:24px">
      <?php foreach ($areas as $aslug => $a): ?>
        <article class="card"><div class="body">
          <h3><a href="<?= e(url_service_area('house-soft-washing', $aslug)) ?>" style="color:var(--navy)">House Soft Washing in <?= e($a['name']) ?></a></h3>
          <p class="muted" style="flex:1"><?= e($a['blurb']) ?></p>
          <p style="margin:6px 0 0"><a href="<?= e(url_service_area('house-soft-washing', $aslug)) ?>"><?= e($a['name']) ?> details →</a></p>
        </div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section style="background:var(--navy);color:#fff">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)"><?= e(reviews()['aggregate']['rating']) ?>★ from <?= e(reviews()['aggregate']['count']) ?> Google reviews</p>
    <h2 style="color:#fff">What Asheville neighbors say</h2>
    <div class="grid grid-2" style="margin-top:26px">
      <?php foreach (reviews()['featured'] as $r): ?>
        <div style="background:var(--navy2);border:1px solid rgba(255,255,255,.08);border-radius:var(--radius);padding:22px">
          <div class="stars">★★★★★</div>
          <p style="color:#e7f1f6">“<?= e($r['quote']) ?>”</p>
          <div style="font-weight:700;color:#fff"><?= e($r['name']) ?></div>
          <div style="color:#9fb8c6;font-size:.85rem"><?= e(areas()[$r['area']]['name'] . ' · ' . services()[$r['service']]['name']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section style="background:linear-gradient(120deg,var(--aqua),var(--aqua2));color:#06222a;text-align:center">
  <div class="wrap">
    <h2 style="color:#06222a">Free estimate — no upsell, no pressure</h2>
    <p class="lead" style="color:#06343d;margin-inline:auto">Tell Mike what needs cleaning and get a straight answer on price.</p>
    <a class="btn btn-dark" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
  </div>
</section>

<?php require __DIR__ . '/../includes/footer.php'; ?>
