<?php
/**
 * Legacy-URL 301 redirects (bonus) — old/loose paths → canonical clean URLs.
 * The front controller checks this map first and issues a 301 if matched.
 * Keys are normalized paths (no trailing slash, lowercase).
 */

return [
    '/index.php'                    => '/',
    '/home'                         => '/',
    '/services.php'                 => '/services',
    '/house-soft-washing'          => '/services/house-soft-washing',
    '/roof-soft-washing'           => '/services/roof-soft-washing',
    '/concrete-cleaning'           => '/services/concrete-cleaning',
    '/driveway-cleaning'           => '/services/concrete-cleaning',
    '/gutter-brightening'          => '/services/gutter-brightening',
    '/services/roof-soft-washing.php' => '/services/roof-soft-washing',
    '/about-us'                     => '/about',
    '/contact-us'                   => '/contact',
    '/testimonials'                 => '/reviews',
];
