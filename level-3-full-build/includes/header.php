<?php
/**
 * Site header (nav) + optional visible breadcrumb trail + opens <main>.
 * A page may set $breadcrumbs = ['Label' => '/path', ...] before including.
 * The nav lives here only.
 */
$active = $active ?? '';
$nav = [
    url_services() => 'Services',
    url_areas()    => 'Areas',
    url_reviews()  => 'Reviews',
    url_blog()     => 'Blog',
    url_about()    => 'About',
    url_contact()  => 'Contact',
];
?>
<header class="site">
  <div class="wrap nav">
    <a class="brand" href="<?= e(url_home()) ?>" aria-label="<?= e(BUSINESS['short']) ?> home">
      <img src="<?= e(asset('logo/logo_1.webp')) ?>" alt="<?= e(BUSINESS['name']) ?> logo" width="42" height="42">
      <span><?= e(BUSINESS['short']) ?><small>Soft washing · <?= e(BUSINESS['city'] . ', ' . BUSINESS['state']) ?></small></span>
    </a>
    <nav class="nav-links" aria-label="Primary">
      <?php foreach ($nav as $href => $label): ?>
        <a href="<?= e($href) ?>"<?= $active === $href ? ' class="active"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 <?= e(BUSINESS['phone']) ?></a>
    </nav>
  </div>
</header>
<main id="main">
<?php if (!empty($breadcrumbs)): ?>
  <div class="wrap"><nav class="crumbs" aria-label="Breadcrumb">
    <?php $last = array_key_last($breadcrumbs); foreach ($breadcrumbs as $label => $path): ?>
      <?php if ($label === $last): ?><span><?= e($label) ?></span><?php else: ?><a href="<?= e($path) ?>"><?= e($label) ?></a> › <?php endif; ?>
    <?php endforeach; ?>
  </nav></div>
<?php endif; ?>
