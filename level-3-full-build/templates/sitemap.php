<?php
/**
 * Dynamic sitemap.xml — lists ONLY indexable URLs. The service-in-area entries
 * come from indexable_pairs() (driven by data/index_map.php), so the sitemap
 * and the per-page robots tag can never drift apart. Includes image entries for
 * the service-in-area pages (image sitemap, bonus).
 */
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";

$urls = [];
// static + hubs (all indexable)
$urls[] = ['loc' => url_home()];
$urls[] = ['loc' => url_services()];
$urls[] = ['loc' => url_areas()];
$urls[] = ['loc' => url_about()];
$urls[] = ['loc' => url_contact()];
$urls[] = ['loc' => url_reviews()];
$urls[] = ['loc' => url_blog()];
foreach (services() as $slug => $svc) {
    $urls[] = ['loc' => url_service($slug), 'images' => array_map('asset_url', array_slice($svc['photos'], 0, 2))];
}
foreach (posts() as $slug => $p) {
    $urls[] = ['loc' => url_post($slug), 'images' => [asset_url($p['image'])]];
}
// service-in-area money pages — ONLY the indexable ones
foreach (indexable_pairs() as [$s, $a]) {
    $urls[] = ['loc' => url_service_area($s, $a), 'images' => array_map('asset_url', array_slice(services()[$s]['photos'], 0, 2))];
}
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= e(canonical($u['loc'])) ?></loc>
<?php foreach ($u['images'] ?? [] as $img): ?>
    <image:image><image:loc><?= e($img) ?></image:loc></image:image>
<?php endforeach; ?>
  </url>
<?php endforeach; ?>
</urlset>
