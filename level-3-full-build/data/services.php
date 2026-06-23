<?php
/**
 * Services — keyed by slug, array order = display/priority order.
 * The ONLY place service content lives. Add a service here and (combined with
 * data/index_map.php) its hub + every indexable service-in-area page appears.
 *
 * Fields the templates remix into local pages:
 *   name, role, price, short, description, why, symptoms[], benefits[],
 *   process[], photo_dir, photos[]
 */

return [
    'house-soft-washing' => [
        'name'        => 'House Soft Washing',
        'role'        => 'lead',
        'price'       => '$0.15–$0.30 / sq ft',
        'short'       => 'Low-pressure house washing that strips algae and pollen without cracking your siding.',
        'description' => 'A low-pressure wash that lifts mildew, algae, and pollen off siding without forcing water behind it or cracking the surface. The detergent does the work — not brute force — so the finish stays intact and the clean lasts.',
        'why'         => 'We never blast siding with high pressure. The right detergent at low pressure means nothing cracks, no water gets driven behind the cladding, and the result holds 2–3x longer than a power-wash blast.',
        'symptoms'    => ['green and black algae on north-facing walls', 'chalky pollen film every spring', 'mildew streaks under eaves and gutters', 'dingy vinyl, fiber-cement, or stucco'],
        'benefits'    => ['No cracked siding or blown seals', 'Plant-safe dilutions, landscaping pre-wet', 'Even, streak-free finish wall to wall', 'Results that last years, not weeks'],
        'process'     => ['Pre-wet and protect landscaping', 'Apply a plant-safe detergent at low pressure', 'Let the solution break down the organic growth', 'Gently rinse from the top down for an even finish'],
        'photo_dir'   => 'services/House_Soft_Washing',
        'photos'      => ['services/House_Soft_Washing/House_Soft_Washing_1.webp','services/House_Soft_Washing/House_Soft_Washing_2.webp','services/House_Soft_Washing/House_Soft_Washing_3.webp','services/House_Soft_Washing/House_Soft_Washing_4.webp'],
    ],
    'roof-soft-washing' => [
        'name'        => 'Roof Soft Washing',
        'role'        => 'secondary',
        'price'       => '$350–$900 per roof',
        'short'       => 'Gentle, low-pressure roof treatment that removes black streaks and protects your shingle warranty.',
        'description' => 'A gentle, low-pressure treatment that kills the black streaks (gloeocapsa magma) and moss on asphalt shingles and restores the roof\'s original look — no walking, no pressure, no granule loss.',
        'why'         => 'We never walk or pressure-wash a roof. Low-pressure treatment is the method asphalt-shingle manufacturers recommend, so the warranty stays intact and you don\'t trade a clean roof for a shorter roof life.',
        'symptoms'    => ['black streaks running down the shingles', 'moss or lichen on shaded slopes', 'a roof that looks decades older than it is', 'algae spreading from a neighbor\'s roof'],
        'benefits'    => ['Manufacturer-recommended, warranty-safe', 'No granule loss from pressure or foot traffic', 'Kills the organism, not just the stain', 'Curb appeal back without a re-roof'],
        'process'     => ['Protect gutters, landscaping, and downspout outlets', 'Apply a low-pressure treatment from ladders/eaves', 'Let it dwell to kill algae and moss at the root', 'Rinse only as needed — the rain finishes the job'],
        'photo_dir'   => 'services/Roof_Soft_Washing',
        'photos'      => ['services/Roof_Soft_Washing/Roof_Soft_Washing_1.webp','services/Roof_Soft_Washing/Roof_Soft_Washing_2.webp','services/Roof_Soft_Washing/Roof_Soft_Washing_3.webp','services/Roof_Soft_Washing/Roof_Soft_Washing_4.webp'],
    ],
    'concrete-cleaning' => [
        'name'        => 'Driveway & Concrete Cleaning',
        'role'        => 'secondary',
        'price'       => '$0.20–$0.40 / sq ft',
        'short'       => 'Even, stripe-free cleaning for driveways, concrete, pavers, and walkways.',
        'description' => 'Even, stripe-free surface cleaning that lifts oil, dirt, and organic staining out of concrete, pavers, and walkways using a flat surface cleaner — no zebra-stripe wand marks, with oil and rust pre-treated before the pass.',
        'why'         => 'A flat surface cleaner gives an even finish across the whole slab instead of the zebra stripes a wand leaves. We pre-treat oil and rust so the stains actually come up, not just the surface grime around them.',
        'symptoms'    => ['oil spots and tire marks on the driveway', 'green organic film on shaded walkways', 'rust stains from furniture or fertilizer', 'dingy pavers with weeds in the joints'],
        'benefits'    => ['Even finish — no wand stripes', 'Oil and rust pre-treated, not smeared', 'Safe for concrete, pavers, and stamped surfaces', 'A driveway that looks re-poured'],
        'process'     => ['Pre-treat oil, rust, and organic stains', 'Clean with a flat surface cleaner for an even pass', 'Detail edges and tight spots by hand', 'Rinse joints and apply post-treatment as needed'],
        'photo_dir'   => 'services/Driveway___Concrete_Cleaning',
        'photos'      => ['services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_1.webp','services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_2.webp','services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_3.webp','services/Driveway___Concrete_Cleaning/Driveway___Concrete_Cleaning_4.webp'],
    ],
    'gutter-brightening' => [
        'name'        => 'Gutter Brightening',
        'role'        => 'add-on',
        'price'       => '$150–$300 per service',
        'short'       => 'Hand-detailed gutter brightening that removes oxidation "tiger stripes" and restores a near-new finish.',
        'description' => 'Removes the oxidation "tiger stripes" off the face of aluminum gutters and brings the finish back to near-new — hand-detailed so the bottom edges aren\'t left streaked, with the troughs cleared while we\'re up there.',
        'why'         => 'Tiger striping is oxidation, not dirt, so a normal rinse won\'t touch it. We hand-detail the face so the whole run matches, and clear the troughs while the ladders are already up.',
        'symptoms'    => ['black "tiger stripes" down the gutter face', 'gutters that look dirty right after rain', 'clogged troughs and overflow at the corners', 'oxidation that a rinse won\'t remove'],
        'benefits'    => ['Hand-detailed, even finish across every run', 'Troughs cleared while we\'re up there', 'Restores the look without replacement', 'Easy add-on to a house wash'],
        'process'     => ['Clear the troughs and downspout openings', 'Apply a brightener to cut the oxidation', 'Hand-detail the face so every run matches', 'Rinse and check the flow'],
        'photo_dir'   => 'services/Gutter_Brightening',
        'photos'      => ['services/Gutter_Brightening/Gutter_Brightening_1.webp','services/Gutter_Brightening/Gutter_Brightening_2.webp','services/Gutter_Brightening/Gutter_Brightening_3.webp','services/Gutter_Brightening/Gutter_Brightening_4.webp'],
    ],
];
