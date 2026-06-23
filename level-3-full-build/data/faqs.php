<?php
/**
 * FAQs. Global four are from the brief. `service` (optional) tags a FAQ to a
 * service so service / service-in-area pages can show a relevant subset and
 * build a focused FAQPage JSON-LD. Helper: faqs_for() in includes/config? -> here.
 */

return [
    ['q' => 'Will soft washing damage my plants?', 'a' => 'No — we pre-wet landscaping and use plant-safe dilutions.', 'service' => 'house-soft-washing'],
    ['q' => 'How long does a house wash last?',     'a' => 'Typically 2–3 years before regrowth in our climate.',     'service' => 'house-soft-washing'],
    ['q' => 'Is soft washing safe for my roof?',    'a' => 'Yes — low-pressure treatment is the method asphalt-shingle manufacturers recommend. We never pressure-wash a roof.', 'service' => 'roof-soft-washing'],
    ['q' => 'Will cleaning damage my concrete or pavers?', 'a' => 'No — a flat surface cleaner spreads the work evenly, and we pre-treat oil and rust so stains lift without etching the surface.', 'service' => 'concrete-cleaning'],
    ['q' => 'Can you brighten gutters without replacing them?', 'a' => 'Usually yes. Tiger striping is oxidation, not dirt — we hand-detail the face to bring the finish back to near-new.', 'service' => 'gutter-brightening'],
    ['q' => 'Do you need to be home?',              'a' => 'No, as long as we have water access and any gate codes.',  'service' => null],
    ['q' => 'Do you offer free estimates?',         'a' => 'Yes — every estimate is free, with no upsell pressure. Call ' . '(828) 555-0142' . ' and Mike will walk you through it.', 'service' => null],
];
