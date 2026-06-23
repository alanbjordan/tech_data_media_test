<?php
/** Blog index (/blog) — lists posts from data/posts.php. */
$posts = posts();
$meta = [
    'title'       => 'Soft Washing Tips | ' . BUSINESS['short'],
    'description' => 'Straight-talking soft washing and exterior cleaning advice for Asheville-area homeowners from Summit Exterior Cleaning.',
    'canonical'   => canonical(url_blog()),
];
$breadcrumbs = ['Home' => url_home(), 'Blog' => url_blog()];
$page_schema = schema_breadcrumbs($breadcrumbs);
$active = url_blog();
require __DIR__ . '/../includes/head.php';
require __DIR__ . '/../includes/header.php';
?>
<section>
  <div class="wrap">
    <p class="eyebrow">From the field</p>
    <h1>Soft washing tips for Asheville-area homes</h1>
    <div class="grid grid-3" style="margin-top:28px">
      <?php foreach ($posts as $slug => $p): ?>
        <article class="card">
          <a class="thumb" href="<?= e(url_post($slug)) ?>"><img src="<?= e(asset($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></a>
          <div class="body">
            <p class="muted" style="font-size:.82rem;margin:0 0 4px"><?= e(date('M j, Y', strtotime($p['date']))) ?></p>
            <h3><a href="<?= e(url_post($slug)) ?>" style="color:var(--navy)"><?= e($p['title']) ?></a></h3>
            <p class="muted" style="flex:1"><?= e($p['excerpt']) ?></p>
            <p style="margin:6px 0 0"><a href="<?= e(url_post($slug)) ?>">Read more →</a></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
