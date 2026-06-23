<?php
/**
 * Selective indexing — the SINGLE source of truth for which service-in-area
 * combinations are worth indexing. This one map drives BOTH:
 *   - the per-page robots tag (combos not listed render with noindex, follow)
 *   - sitemap.xml (lists ONLY the combos listed here)
 *
 * A value of '*' means "every area" — so adding a new area to data/areas.php
 * AUTOMATICALLY produces an indexed page for the lead service (it appears in
 * the site and the sitemap with no edit here). Secondary services stay an
 * explicit, curated subset.
 *
 * Strategy (realistic mix, ~11 of 20 combos indexed today):
 *   - House Soft Washing (lead)  → '*'  (every area, incl. any added later)
 *   - Roof / Concrete (secondary)→ only the areas with real demand
 *   - Gutter Brightening (add-on)→ noindex everywhere (thin on its own)
 *
 * To change indexing strategy, edit ONLY this file.
 */

return [
    'house-soft-washing' => '*',
    'roof-soft-washing'  => ['asheville', 'hendersonville', 'black-mountain'],
    'concrete-cleaning'  => ['asheville', 'hendersonville', 'fletcher'],
    'gutter-brightening' => [], // add-on — noindex in every area
];
