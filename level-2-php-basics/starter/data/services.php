<?php
/**
 * The ONLY place service content lives.
 *
 * Keyed by slug. Every page that shows a service reads from this array —
 * the homepage grid, the services hub (services/index.php), and the single
 * services/service-template.php that renders each service page.
 *
 * Array order = display order. The brief's EXTRA NOTES set the emphasis:
 * lead with House Soft Washing; Roof and Driveway/Concrete are strong
 * secondaries; Gutter Brightening is an add-on we mention but don't lead with.
 *
 * To add a 5th service: add ONE entry here. Its service page and its listing
 * on the homepage + services hub appear automatically — no new page files,
 * no other edits.
 */

return [
    'house-soft-washing' => [
        'name'        => 'House Soft Washing',
        'role'        => 'lead',          // lead | secondary | add-on
        'price'       => '$0.15–$0.30 / sq ft',
        'tagline'     => 'Low-pressure house washing in Asheville that strips algae and pollen without cracking your siding.',
        'description' => 'A low-pressure wash that strips mildew, algae, and pollen off siding without forcing water behind it or cracking the surface. Detergent does the work, not brute force.',
        'why'         => 'We never blast siding with high pressure — detergent does the work at low pressure, so the finish lasts and nothing gets damaged.',
        'photos'      => [
            'services/House_Soft_Washing/House_Soft_Washing_1.webp',
            'services/House_Soft_Washing/House_Soft_Washing_2.webp',
            'services/House_Soft_Washing/House_Soft_Washing_3.webp',
        ],
    ],
    'roof-soft-washing' => [
        'name'        => 'Roof Soft Washing',
        'role'        => 'secondary',
        'price'       => '$350–$900 per roof',
        'tagline'     => 'Gentle, low-pressure roof treatment that removes black streaks and keeps your shingle warranty intact.',
        'description' => 'A gentle, low-pressure treatment that kills the black streaks (gloeocapsa magma) on shingles and restores the roof\'s look.',
        'why'         => 'We never walk or pressure-wash a roof. Low-pressure treatment only — the method asphalt-shingle manufacturers actually recommend, so the warranty stays intact.',
        'photos'      => [
            'services/Roof_Soft_Washing/Roof_Soft_Washing_1.webp',
            'services/Roof_Soft_Washing/Roof_Soft_Washing_2.webp',
            'services/Roof_Soft_Washing/Roof_Soft_Washing_3.webp',
        ],
    ],
    'concrete-cleaning' => [
        'name'        => 'Driveway & Concrete Cleaning',
        'role'        => 'secondary',
        'price'       => '$0.20–$0.40 / sq ft',
        'tagline'     => 'Even, stripe-free cleaning for driveways, concrete, pavers, and walkways across the Asheville area.',
        'description' => 'Even, stripe-free surface cleaning that lifts oil, dirt, and organic staining out of concrete, pavers, and walkways.',
        'why'         => 'We use a flat surface cleaner for an even finish — no zebra-stripe wand marks — and pre-treat oil and rust before the pass.',
        'photos'      => [
            'services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_1.webp',
            'services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_2.webp',
            'services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_3.webp',
        ],
    ],
    'gutter-brightening' => [
        'name'        => 'Gutter Brightening',
        'role'        => 'add-on',
        'price'       => '$150–$300 per service',
        'tagline'     => 'Hand-detailed gutter brightening that removes oxidation "tiger stripes" and restores a near-new finish.',
        'description' => 'Removes the oxidation "tiger stripes" off the face of aluminum gutters and brings the finish back to near-new.',
        'why'         => 'Hand-detailed — we don\'t leave the bottom edges streaked, and we clear the troughs while we\'re up there.',
        'photos'      => [
            'services/Gutter_Brightening/Gutter_Brightening_1.webp',
            'services/Gutter_Brightening/Gutter_Brightening_2.webp',
            'services/Gutter_Brightening/Gutter_Brightening_3.webp',
        ],
    ],
];
