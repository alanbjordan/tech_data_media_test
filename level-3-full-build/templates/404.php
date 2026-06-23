<?php
/** Custom 404. The front controller sends the 404 status before requiring this. */
require_once __DIR__ . '/../includes/config.php';
$meta = [
    'title'       => 'Page not found | ' . BUSINESS['short'],
    'description' => 'That page could not be found. Browse our exterior cleaning services and service areas.',
    'canonical'   => canonical('/404'),
    'robots'      => 'noindex, follow',
];
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>
<section>
  <div class="wrap narrow center">
    <h1>We couldn't find that page</h1>
    <p class="lead" style="margin-inline:auto">The link may be old or mistyped. Here's where to go next:</p>
    <p style="display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-top:18px">
      <a class="btn btn-primary" href="<?= e(url_home()) ?>">Home</a>
      <a class="btn btn-dark" href="<?= e(url_services()) ?>">All services</a>
      <a class="btn btn-dark" href="<?= e(url_areas()) ?>">Areas we serve</a>
      <a class="btn btn-dark" href="<?= e(tel_link()) ?>">📞 <?= e(BUSINESS['phone']) ?></a>
    </p>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
