<?php
/**
 * Blog posts (bonus) — keyed by slug. One post template renders all of them
 * from this data; the blog index loops it. Add a post = one entry here.
 * `body` is an array of paragraphs (escaped on render).
 */

return [
    'soft-washing-vs-pressure-washing' => [
        'title'   => 'Soft Washing vs. Pressure Washing in Asheville, NC',
        'date'    => '2026-05-12',
        'service' => 'house-soft-washing',
        'image'   => 'services/House_Soft_Washing/House_Soft_Washing_2.webp',
        'excerpt' => 'High pressure feels powerful, but on siding and roofs it does more harm than good. Here\'s when soft washing is the right call.',
        'body'    => [
            'If you\'ve watched someone blast a driveway with a pressure washer, it\'s tempting to think the same approach works on your whole house. On flat concrete, high pressure is fine. On siding, roofs, and painted trim, it\'s the fastest way to crack a surface, force water behind the cladding, and strip the finish you paid for.',
            'Soft washing flips the ratio. Instead of relying on force, it uses the correct detergent at low pressure to break down algae, mildew, and pollen at the source. The growth dies and rinses away, and because nothing is being blasted off, the clean lasts 2–3x longer than a power-wash blast.',
            'In the Asheville area, where heavy tree canopy keeps north-facing walls and shaded roofs damp, soft washing is almost always the right method for anything above the ground. Save the high pressure for the driveway — and even then, a flat surface cleaner beats a wand.',
        ],
    ],
    'why-roofs-streak-black' => [
        'title'   => 'Why Roofs Streak Black (and Don\'t Pressure-Wash)',
        'date'    => '2026-06-02',
        'service' => 'roof-soft-washing',
        'image'   => 'services/Roof_Soft_Washing/Roof_Soft_Washing_2.webp',
        'excerpt' => 'Those black streaks are a living organism, not dirt. Here\'s what actually removes them without voiding your shingle warranty.',
        'body'    => [
            'The black streaks running down asphalt shingles are gloeocapsa magma — an algae that feeds on the limestone filler in modern shingles. It spreads on shaded, damp slopes, which is why you see it worst on north-facing roofs and in higher, cooler spots like Black Mountain and toward Montreat.',
            'Because it\'s a living organism, rinsing the surface doesn\'t fix it — the streaks come right back. And walking or pressure-washing a roof strips granules, shortens its life, and can void the manufacturer\'s warranty. That\'s a clean roof bought at the cost of a shorter roof.',
            'The method shingle manufacturers actually recommend is a low-pressure soft wash that treats the algae at the root. No foot traffic, no pressure, no granule loss — just the growth killed and the roof\'s look restored.',
        ],
    ],
];
