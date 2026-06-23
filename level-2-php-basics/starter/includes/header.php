<?php
/**
 * Shared header — <head>, brand wordmark, and primary nav.
 * Included by EVERY page. The nav lives here and nowhere else.
 *
 * A page sets these before including this file (all optional):
 *   $page_title, $page_desc, $active (nav path to highlight),
 *   $services (array, enables LocalBusiness OfferCatalog),
 *   $with_faq (bool, adds FAQPage JSON-LD).
 */
require_once __DIR__ . '/config.php';

$page_title = $page_title ?? (BUSINESS['name'] . ' | Exterior Cleaning in Asheville, NC');
$page_desc  = $page_desc  ?? BUSINESS['tagline'];
$active     = $active     ?? '';
$canonical  = 'https://' . BUSINESS['domain'] . ($_SERVER['REQUEST_URI'] ?? '/');
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?></title>
<meta name="description" content="<?= e($page_desc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta name="theme-color" content="#0e2233">
<?= business_jsonld($services ?? []) ?>
<?php if (!empty($with_faq)) echo "\n" . faq_jsonld(); ?>
<style>
  :root{
    --navy:#0e2233;--navy2:#122c41;--navy-deep:#0a1a27;--aqua:#2bb6c4;--aqua2:#57d0db;
    --ink:#11202b;--muted:#5b7184;--line:#e1e8ee;--bg:#fff;--soft:#f4f8fa;--star:#f5b301;
    --radius:14px;--shadow:0 10px 30px rgba(14,34,51,.10);--maxw:1100px;
  }
  *{box-sizing:border-box}
  body{margin:0;font-family:"Segoe UI",system-ui,-apple-system,Roboto,Helvetica,Arial,sans-serif;color:var(--ink);background:var(--bg);line-height:1.6}
  img{max-width:100%;display:block}
  a{color:var(--aqua);text-decoration:none}
  h1,h2,h3{line-height:1.15;margin:0 0 .4em;color:var(--navy);letter-spacing:-.01em}
  h1{font-size:clamp(1.9rem,1.2rem+2.6vw,2.9rem)}
  h2{font-size:clamp(1.5rem,1rem+2vw,2.2rem)}
  p{margin:0 0 1rem}
  .wrap{max-width:var(--maxw);margin:0 auto;padding:0 20px}
  section{padding:clamp(40px,6vw,80px) 0}
  .eyebrow{text-transform:uppercase;letter-spacing:.14em;font-weight:700;font-size:.76rem;color:var(--aqua);margin:0 0 .5rem}
  .lead{font-size:1.06rem;color:var(--muted);max-width:62ch}
  .muted{color:var(--muted)}
  .btn{display:inline-flex;align-items:center;gap:.5em;cursor:pointer;font-weight:700;font-size:1rem;padding:13px 24px;border-radius:999px;border:2px solid transparent;transition:transform .12s,background .12s}
  .btn:active{transform:translateY(1px)}
  .btn-primary{background:var(--aqua);color:#06222a;box-shadow:0 8px 20px rgba(43,182,196,.32)}
  .btn-primary:hover{background:var(--aqua2)}
  .btn-ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.5)}
  .btn-ghost:hover{border-color:#fff}
  .btn-dark{background:var(--navy);color:#fff}
  .badge{display:inline-block;font-size:.7rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;padding:4px 10px;border-radius:999px}
  .badge-lead{background:var(--aqua);color:#06222a}
  .badge-add{background:var(--soft);color:var(--muted);border:1px solid var(--line)}
  .stars{color:var(--star);letter-spacing:1px}
  .grid{display:grid;gap:20px}
  .grid-3{grid-template-columns:repeat(3,1fr)}
  .grid-2{grid-template-columns:repeat(2,1fr)}
  @media(max-width:820px){.grid-3{grid-template-columns:repeat(2,1fr)}}
  @media(max-width:560px){.grid-3,.grid-2{grid-template-columns:1fr}}
  /* header */
  header.site{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.95);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
  .nav{display:flex;align-items:center;justify-content:space-between;gap:14px;min-height:64px}
  .brand{display:flex;align-items:center;gap:11px;font-weight:800;color:var(--navy)}
  .brand img{width:42px;height:42px;object-fit:cover;border-radius:9px;background:var(--navy)}
  .brand small{display:block;font-weight:600;font-size:.7rem;color:var(--muted)}
  .nav-links{display:flex;gap:22px;align-items:center}
  .nav-links a{color:var(--ink);font-weight:600;font-size:.95rem}
  .nav-links a:hover,.nav-links a.active{color:var(--aqua)}
  @media(max-width:680px){.nav-links{display:none}}
  /* cards */
  .card{border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;background:#fff;box-shadow:var(--shadow);display:flex;flex-direction:column}
  .card .thumb{aspect-ratio:16/10;background:var(--navy)}
  .card .thumb img{width:100%;height:100%;object-fit:cover}
  .card .body{padding:20px 22px;flex:1;display:flex;flex-direction:column}
  .card h3{margin-bottom:.3em}
  .price{font-weight:700;color:var(--navy)}
  .price span{color:var(--muted);font-weight:600;font-size:.88rem}
  /* gallery */
  .gallery{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
  .gallery img{aspect-ratio:4/3;object-fit:cover;border-radius:10px;box-shadow:var(--shadow)}
  @media(max-width:560px){.gallery{grid-template-columns:repeat(2,1fr)}}
  /* footer */
  footer.site{background:var(--navy-deep);color:#c7d6e0;padding:42px 0 56px;font-size:.92rem}
  footer.site a{color:#cfe6ec}
  footer.site .cols{display:flex;flex-wrap:wrap;gap:24px 56px;justify-content:space-between}
  footer.site .credit{margin-top:26px;padding-top:16px;border-top:1px solid rgba(255,255,255,.1);color:#8aa6b6}
  footer.site .credit strong{color:var(--aqua2)}
  .skip{position:absolute;left:-999px}.skip:focus{left:8px;top:8px;background:var(--navy);color:#fff;padding:8px 14px;border-radius:6px;z-index:100}
  @media(prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site">
  <div class="wrap nav">
    <a class="brand" href="/" aria-label="<?= e(BUSINESS['short']) ?> home">
      <img src="<?= e(photo('logo/logo_1.webp')) ?>" alt="<?= e(BUSINESS['name']) ?> logo" width="42" height="42">
      <span><?= e(BUSINESS['short']) ?><small>Soft washing · <?= e(BUSINESS['city'] . ', ' . BUSINESS['state']) ?></small></span>
    </a>
    <nav class="nav-links" aria-label="Primary">
      <?php foreach (NAV as $href => $label): ?>
        <a href="<?= e($href) ?>"<?= $active === $href ? ' class="active"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a class="btn btn-primary" href="<?= e(tel_link()) ?>">📞 <?= e(BUSINESS['phone']) ?></a>
    </nav>
  </div>
</header>
<main id="main">
