<?php
/** Dynamic robots.txt — points crawlers at the sitemap. */
header('Content-Type: text/plain; charset=utf-8');
?>
User-agent: *
Allow: /
Disallow: /api/

Sitemap: <?= SITE_URL ?>/sitemap.xml
