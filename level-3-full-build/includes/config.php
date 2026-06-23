<?php
/**
 * Site-wide config + helpers for Summit Exterior Cleaning LLC (Level 3).
 *
 * The ONE place business facts + URL/asset/escaping helpers live. All content
 * (services, areas, reviews, indexing, faqs, posts, redirects) lives in data/.
 * Values from ../CLIENT-BRIEF.txt.
 */

const SITE_HOST = 'summitexteriorclean.com';
const SITE_URL  = 'https://summitexteriorclean.com';

const BUSINESS = [
    'name'       => 'Summit Exterior Cleaning LLC',
    'short'      => 'Summit Exterior Cleaning',
    'owner'      => 'Mike Reyes',
    'phone'      => '(828) 555-0142',
    'phone_e164' => '+18285550142',
    'email'      => 'mike@summitexteriorclean.com',
    'street'     => '100 Example St',
    'city'       => 'Asheville',
    'state'      => 'NC',
    'zip'        => '28801',
    'radius'     => '30-mile radius from Asheville',
    'hours'      => 'Mon–Fri 7am–6pm · Sat 8am–2pm',
    'years'      => '9',
    'payments'   => 'Cash, Check, Venmo, Card',
    'cta'        => 'Call me',
    'tagline'    => 'Soft washing that lasts — siding, concrete, roofs, and gutters across the Asheville area.',
    'edge'       => 'the correct pressure and detergent for every surface, so nothing gets damaged and results last 2–3x longer than a power-wash blast',
    'target_term'=> 'pressure washing Asheville NC',
    'counties'   => 'Buncombe & Henderson counties',
];

/* ---------- data loaders (cached per request) ---------- */
function data(string $name): array {
    static $cache = [];
    if (!isset($cache[$name])) {
        $cache[$name] = require __DIR__ . '/../data/' . $name . '.php';
    }
    return $cache[$name];
}
function services(): array { return data('services'); }
function areas(): array    { return data('areas'); }
function reviews(): array  { return data('reviews'); }
function faqs(): array     { return data('faqs'); }
function posts(): array    { return data('posts'); }
function index_map(): array{ return data('index_map'); }

/* ---------- selective indexing (single source of truth) ---------- */
function is_indexable(string $service, string $area): bool {
    $rule = index_map()[$service] ?? [];
    if ($rule === '*') return isset(areas()[$area]);   // every area
    return in_array($area, $rule, true);
}

/** Every indexable [service, area] pair — drives the sitemap. */
function indexable_pairs(): array {
    $pairs = [];
    foreach (index_map() as $service => $rule) {
        $areaSlugs = $rule === '*' ? array_keys(areas()) : $rule;
        foreach ($areaSlugs as $area) {
            if (isset(areas()[$area])) {
                $pairs[] = [$service, $area];
            }
        }
    }
    return $pairs;
}

/** FAQs relevant to a service: its own + a couple of general ones, capped. */
function faqs_for(?string $serviceSlug, int $limit = 4): array {
    $all = faqs();
    $specific = array_values(array_filter($all, fn($f) => ($f['service'] ?? null) === $serviceSlug));
    $general  = array_values(array_filter($all, fn($f) => ($f['service'] ?? null) === null));
    return array_slice(array_merge($specific, $general), 0, $limit);
}

/* ---------- escaping / formatting ---------- */
function e($s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
function clip(string $s, int $max): string {
    $s = trim(preg_replace('/\s+/', ' ', $s));
    return strlen($s) <= $max ? $s : rtrim(substr($s, 0, $max - 1)) . '…';
}

/* ---------- URLs (clean, no query strings, no trailing slash) ---------- */
function url_home(): string                 { return '/'; }
function url_services(): string             { return '/services'; }
function url_service(string $s): string     { return '/services/' . $s; }
function url_service_area(string $s, string $a): string { return '/services/' . $s . '/' . $a; }
function url_areas(): string                { return '/areas'; }
function url_about(): string                { return '/about'; }
function url_contact(): string              { return '/contact'; }
function url_reviews(): string              { return '/reviews'; }
function url_blog(): string                 { return '/blog'; }
function url_post(string $slug): string     { return '/blog/' . $slug; }
function canonical(string $path): string    { return SITE_URL . ($path === '/' ? '/' : rtrim($path, '/')); }

/* ---------- assets ---------- */
function asset(string $rel): string { return '/assets/images/' . ltrim($rel, '/'); }
function asset_url(string $rel): string { return SITE_URL . asset($rel); }
function tel_link(): string { return 'tel:' . BUSINESS['phone_e164']; }

// JSON-LD builders depend on the helpers above — load them here so schema_*()
// is available to templates as soon as config is loaded (templates build
// $page_schema before head.php runs).
require_once __DIR__ . '/schema.php';
