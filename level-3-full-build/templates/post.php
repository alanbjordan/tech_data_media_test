<?php
/** Blog post (/blog/<slug>) — one template renders every post. Expects $postSlug. */
$p = posts()[$postSlug];
$meta = [
    'title'       => $p['title'],
    'description' => $p['excerpt'],
    'canonical'   => canonical(url_post($postSlug)),
    'og_image'    => asset_url($p['image']),
];
$breadcrumbs = ['Home' => url_home(), 'Blog' => url_blog(), $p['title'] => url_post($postSlug)];
$article = jsonld([
    '@context' => 'https://schema.org', '@type' => 'BlogPosting',
    'headline' => $p['title'], 'datePublished' => $p['date'],
    'image' => asset_url($p['image']),
    'author' => ['@type' => 'Organization', 'name' => BUSINESS['name']],
    'publisher' => ['@type' => 'Organization', 'name' => BUSINESS['name']],
    'mainEntityOfPage' => canonical(url_post($postSlug)),
]);
$page_schema = schema_breadcrumbs($breadcrumbs) . "\n" . $article;
$active = url_blog();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>
<section>
  <article class="wrap narrow">
    <p class="muted" style="font-size:.85rem"><?= e(date('F j, Y', strtotime($p['date']))) ?></p>
    <h1><?= e($p['title']) ?></h1>
    <img src="<?= e(asset($p['image'])) ?>" alt="<?= e($p['title']) ?>" style="border-radius:var(--radius);margin:18px 0" loading="lazy">
    <?php foreach ($p['body'] as $para): ?><p style="color:var(--ink)"><?= e($para) ?></p><?php endforeach; ?>
    <?php if (!empty($p['service']) && isset(services()[$p['service']])): ?>
      <p style="margin-top:18px"><a class="btn btn-primary" href="<?= e(url_service($p['service'])) ?>">See <?= e(services()[$p['service']]['name']) ?> →</a></p>
    <?php endif; ?>
  </article>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
