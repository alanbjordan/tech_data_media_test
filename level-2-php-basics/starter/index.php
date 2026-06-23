<?php
/**
 * Homepage. Reads services from data/services.php and renders the grid by
 * looping the array (lead service first). All shared chrome via the includes.
 */
require_once __DIR__ . '/includes/config.php';
$services = require __DIR__ . '/data/services.php';

$lead = $services['house-soft-washing'] ?? reset($services);

$page_title = 'Pressure Washing Asheville NC | House Soft Washing — ' . BUSINESS['short'];
$page_desc  = 'Soft washing & pressure washing in Asheville, NC. ' . BUSINESS['edge'] . ' Insured, ' . BUSINESS['rating'] . '★, free estimates — call ' . BUSINESS['phone'] . '.';
$active     = '/';
$with_faq   = true;
require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section style="background:linear-gradient(120deg,rgba(8,22,33,.92),rgba(14,34,51,.78)),url('<?= e(photo($lead['photos'][0])) ?>') center/cover;color:#fff">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)">Soft Washing · <?= e(BUSINESS['city'] . ', ' . BUSINESS['state']) ?></p>
    <h1 style="color:#fff;max-width:18ch">House Soft Washing that strips years of algae — without cracking your siding</h1>
    <p class="lead" style="color:#d7e6ee;max-width:54ch"><?= e(BUSINESS['edge']) ?></p>
    <p><span class="stars">★★★★★</span> <span style="color:#eaf5f8"><?= e(BUSINESS['rating']) ?> from <?= e(BUSINESS['reviews']) ?> Google reviews · <?= e(BUSINESS['years']) ?> years · Insured · Free estimates</span></p>
    <p style="margin-top:22px;display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
      <a class="btn btn-ghost" href="/services/">View services</a>
    </p>
  </div>
</section>

<!-- TRUST STRIP -->
<section style="background:var(--navy-deep);color:#fff;padding:0">
  <div class="wrap grid grid-3" style="gap:1px;background:rgba(255,255,255,.08);grid-template-columns:repeat(4,1fr)">
    <?php
    $stats = [
        [BUSINESS['years'], 'Years in business'],
        [BUSINESS['rating'] . '★', BUSINESS['reviews'] . ' Google reviews'],
        ['30 mi', 'Radius from Asheville'],
        ['Free', 'No-pressure estimates'],
    ];
    foreach ($stats as [$num, $lbl]): ?>
      <div style="background:var(--navy-deep);padding:24px 14px;text-align:center">
        <div style="font-size:1.6rem;font-weight:800;color:var(--aqua2)"><?= e($num) ?></div>
        <div style="font-size:.8rem;color:#b9cdd9"><?= e($lbl) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- SERVICES (looped from data) -->
<section style="background:var(--soft)">
  <div class="wrap">
    <p class="eyebrow">What we clean</p>
    <h2>Our services</h2>
    <p class="lead">House soft washing is what we lead with — it's where the low-pressure method matters most. Roof and concrete are strong follow-ons; gutters are an easy add-on while we're there.</p>
    <div class="grid grid-3" style="margin-top:28px">
      <?php foreach ($services as $slug => $svc): ?>
        <article class="card">
          <div class="thumb"><img src="<?= e(photo($svc['photos'][0])) ?>" alt="<?= e($svc['name']) ?> in <?= e(BUSINESS['city']) ?>, <?= e(BUSINESS['state']) ?>" loading="lazy"></div>
          <div class="body">
            <div style="margin-bottom:8px">
              <?php if ($svc['role'] === 'lead'): ?><span class="badge badge-lead">Lead service</span>
              <?php elseif ($svc['role'] === 'add-on'): ?><span class="badge badge-add">Add-on</span><?php endif; ?>
            </div>
            <h3><?= e($svc['name']) ?></h3>
            <p class="muted" style="flex:1"><?= e($svc['tagline']) ?></p>
            <p class="price"><?= e($svc['price']) ?></p>
            <p style="margin:6px 0 0"><a href="/services/service-template.php?service=<?= e($slug) ?>">Learn more →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- REVIEWS (looped from data) -->
<section style="background:var(--navy);color:#fff">
  <div class="wrap">
    <p class="eyebrow" style="color:var(--aqua2)"><?= e(BUSINESS['rating']) ?>★ from <?= e(BUSINESS['reviews']) ?> Google reviews</p>
    <h2 style="color:#fff">What Asheville neighbors say</h2>
    <div class="grid grid-2" style="margin-top:26px">
      <?php foreach (array_slice(REVIEWS, 0, 4) as $r): ?>
        <div style="background:var(--navy2);border:1px solid rgba(255,255,255,.08);border-radius:var(--radius);padding:22px">
          <div class="stars">★★★★★</div>
          <p style="color:#e7f1f6">“<?= e($r['quote']) ?>”</p>
          <div style="font-weight:700;color:#fff"><?= e($r['name']) ?></div>
          <div style="color:#9fb8c6;font-size:.85rem"><?= e($r['city'] . ' · ' . $r['service']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="background:linear-gradient(120deg,var(--aqua),var(--aqua2));color:#06222a;text-align:center">
  <div class="wrap">
    <h2 style="color:#06222a">Free estimate — no upsell, no pressure</h2>
    <p class="lead" style="color:#06343d;margin-inline:auto">Tell Mike what needs cleaning and get a straight answer on price.</p>
    <a class="btn btn-dark" href="<?= e(tel_link()) ?>">📞 Call <?= e(BUSINESS['phone']) ?></a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
