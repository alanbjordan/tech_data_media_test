<?php
/**
 * <head> + opening <body>. A page sets $meta before including this:
 *   $meta['title'], ['description'], ['canonical'], ['robots'] (default index,follow),
 *   ['og_image']. Optional $page_schema = extra JSON-LD string(s).
 * LocalBusiness JSON-LD is emitted on every page.
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/schema.php';

$title     = $meta['title']       ?? BUSINESS['name'];
$desc      = $meta['description'] ?? BUSINESS['tagline'];
$canon     = $meta['canonical']   ?? canonical($_SERVER['REQUEST_URI'] ?? '/');
$robots    = $meta['robots']      ?? 'index, follow';
$og_image  = $meta['og_image']    ?? asset_url('logo/logo_1.webp');
$page_schema = $page_schema ?? '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(clip($title, 60)) ?></title>
<meta name="description" content="<?= e(clip($desc, 155)) ?>">
<link rel="canonical" href="<?= e($canon) ?>">
<meta name="robots" content="<?= e($robots) ?>">
<meta name="theme-color" content="#0e2233">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e(clip($title, 60)) ?>">
<meta property="og:description" content="<?= e(clip($desc, 155)) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<meta property="og:image" content="<?= e($og_image) ?>">
<?= schema_localbusiness() ?>
<?= $page_schema ?>
<style>
  /* critical CSS, inlined (perf) */
  :root{--navy:#0e2233;--navy2:#122c41;--navy-deep:#0a1a27;--aqua:#2bb6c4;--aqua2:#57d0db;
    --ink:#11202b;--muted:#5b7184;--line:#e1e8ee;--bg:#fff;--soft:#f4f8fa;--star:#f5b301;
    --radius:14px;--shadow:0 10px 30px rgba(14,34,51,.10);--maxw:1120px}
  *{box-sizing:border-box}
  body{margin:0;font-family:"Segoe UI",system-ui,-apple-system,Roboto,Helvetica,Arial,sans-serif;color:var(--ink);background:var(--bg);line-height:1.65}
  img{max-width:100%;display:block}a{color:var(--aqua);text-decoration:none}
  h1,h2,h3{line-height:1.15;margin:0 0 .45em;color:var(--navy);letter-spacing:-.01em}
  h1{font-size:clamp(1.9rem,1.2rem+2.6vw,2.9rem)}h2{font-size:clamp(1.45rem,1rem+1.8vw,2.1rem)}h3{font-size:1.16rem}
  p{margin:0 0 1rem}
  .wrap{max-width:var(--maxw);margin:0 auto;padding:0 20px}
  .narrow{max-width:760px}
  section{padding:clamp(40px,6vw,76px) 0}
  .eyebrow{text-transform:uppercase;letter-spacing:.14em;font-weight:700;font-size:.76rem;color:var(--aqua);margin:0 0 .5rem}
  .lead{font-size:1.07rem;color:var(--muted)}
  .muted{color:var(--muted)}.center{text-align:center}
  .btn{display:inline-flex;align-items:center;gap:.5em;cursor:pointer;font-weight:700;font-size:1rem;padding:13px 24px;border-radius:999px;border:2px solid transparent;transition:transform .12s,background .12s}
  .btn:active{transform:translateY(1px)}
  .btn-primary{background:var(--aqua);color:#06222a;box-shadow:0 8px 20px rgba(43,182,196,.32)}.btn-primary:hover{background:var(--aqua2)}
  .btn-ghost{background:transparent;color:#fff;border-color:rgba(255,255,255,.5)}.btn-ghost:hover{border-color:#fff}
  .btn-dark{background:var(--navy);color:#fff}
  .badge{display:inline-block;font-size:.7rem;font-weight:800;letter-spacing:.05em;text-transform:uppercase;padding:4px 10px;border-radius:999px}
  .badge-lead{background:var(--aqua);color:#06222a}.badge-add{background:var(--soft);color:var(--muted);border:1px solid var(--line)}
  .stars{color:var(--star);letter-spacing:1px}
  .grid{display:grid;gap:20px}.grid-3{grid-template-columns:repeat(3,1fr)}.grid-2{grid-template-columns:repeat(2,1fr)}
  @media(max-width:820px){.grid-3{grid-template-columns:repeat(2,1fr)}}
  @media(max-width:560px){.grid-3,.grid-2{grid-template-columns:1fr}}
  header.site{position:sticky;top:0;z-index:50;background:rgba(255,255,255,.95);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
  .nav{display:flex;align-items:center;justify-content:space-between;gap:14px;min-height:64px}
  .brand{display:flex;align-items:center;gap:11px;font-weight:800;color:var(--navy)}
  .brand img{width:42px;height:42px;object-fit:cover;border-radius:9px;background:var(--navy)}
  .brand small{display:block;font-weight:600;font-size:.7rem;color:var(--muted)}
  .nav-links{display:flex;gap:20px;align-items:center}
  .nav-links a{color:var(--ink);font-weight:600;font-size:.95rem}.nav-links a:hover,.nav-links a.active{color:var(--aqua)}
  @media(max-width:760px){.nav-links{display:none}}
  .crumbs{font-size:.82rem;color:var(--muted);padding:14px 0}
  .crumbs a{color:var(--muted)}.crumbs a:hover{color:var(--aqua)}
  .card{border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;background:#fff;box-shadow:var(--shadow);display:flex;flex-direction:column}
  .card .thumb{aspect-ratio:16/10;background:var(--navy)}.card .thumb img{width:100%;height:100%;object-fit:cover}
  .card .body{padding:20px 22px;flex:1;display:flex;flex-direction:column}.card h3{margin-bottom:.3em}
  .price{font-weight:700;color:var(--navy)}.price span{color:var(--muted);font-weight:600;font-size:.88rem}
  .gallery{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}.gallery img{aspect-ratio:4/3;object-fit:cover;border-radius:10px;box-shadow:var(--shadow)}
  @media(max-width:680px){.gallery{grid-template-columns:repeat(2,1fr)}}
  .hero{position:relative;color:#fff}.hero .wrap{position:relative;z-index:1}
  .checklist{list-style:none;padding:0;margin:0;display:grid;gap:10px}
  .checklist li{display:flex;gap:10px}.checklist .tick{color:var(--aqua);font-weight:800;flex:none}
  .notice{background:#fff7e6;border:1px solid #f0d9a8;color:#7a5b12;border-radius:10px;padding:10px 14px;font-size:.85rem}
  footer.site{background:var(--navy-deep);color:#c7d6e0;padding:42px 0 60px;font-size:.92rem}
  footer.site a{color:#cfe6ec}footer.site .cols{display:flex;flex-wrap:wrap;gap:24px 56px;justify-content:space-between}
  footer.site .credit{margin-top:26px;padding-top:16px;border-top:1px solid rgba(255,255,255,.1);color:#8aa6b6}
  footer.site .credit strong{color:var(--aqua2)}
  .skip{position:absolute;left:-999px}.skip:focus{left:8px;top:8px;background:var(--navy);color:#fff;padding:8px 14px;border-radius:6px;z-index:100}
  @media(prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
