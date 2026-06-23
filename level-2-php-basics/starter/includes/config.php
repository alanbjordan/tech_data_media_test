<?php
/**
 * Site-wide config + tiny helpers for Summit Exterior Cleaning LLC.
 *
 * This is the ONE place the business facts live (NAP, hours, rating, nav,
 * reviews, FAQs). Pages and includes read from here — nothing about the
 * business is copy-pasted into markup. Services live in data/services.php.
 *
 * All values pulled from ../CLIENT-BRIEF.txt.
 */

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
    'radius'     => '30 miles from Asheville',
    'hours'      => 'Mon–Fri 7am–6pm · Sat 8am–2pm',
    'rating'     => '4.9',
    'reviews'    => '87',
    'years'      => '9',
    'payments'   => 'Cash, Check, Venmo, Card',
    'cta'        => 'Call me',
    'domain'     => 'summitexteriorclean.com',
    'tagline'    => 'Soft washing that lasts — siding, concrete, roofs, and gutters across the Asheville area.',
    'edge'       => 'The soft-wash method: the correct pressure and detergent for every surface, so nothing gets damaged and results last 2–3x longer than a power-wash blast.',
    'areas'      => ['Asheville', 'Hendersonville', 'Black Mountain', 'Weaverville', 'Fletcher'],
    'target_term'=> 'pressure washing Asheville NC',
];

// Photos are the client's own WebP files (../../client-photos), reachable under
// the docroot via the committed `client-photos` symlink in this folder.
// Swap this one constant if the asset path ever changes.
const ASSET_BASE = '/client-photos';

// Primary nav — defined once, rendered by includes/header.php on every page.
const NAV = [
    '/'            => 'Home',
    '/services/'   => 'Services',
    '/about.php'   => 'About',
    '/contact.php' => 'Contact',
];

// Featured reviews (from the brief).
const REVIEWS = [
    ['quote' => 'Mike got 9 years of algae off our north-facing siding in an afternoon. Looks brand new.', 'name' => 'Karen D.', 'city' => 'Hendersonville', 'service' => 'House Soft Washing'],
    ['quote' => 'Driveway looked like we\'d repoured it. Showed up on time, fair price.',                  'name' => 'Tom B.',   'city' => 'Asheville',       'service' => 'Driveway & Concrete Cleaning'],
    ['quote' => 'The black streaks on our roof are completely gone. No pressure, no damage.',             'name' => 'Dana R.',  'city' => 'Black Mountain',  'service' => 'Roof Soft Washing'],
    ['quote' => 'Set up a recurring wash for our HOA. Reliable, and the houses always look great.',       'name' => 'Greg M.',  'city' => 'Weaverville',     'service' => 'House Soft Washing'],
];

// FAQs (from the brief) — feed the FAQPage JSON-LD.
const FAQS = [
    ['q' => 'Will soft washing damage my plants?', 'a' => 'No — we pre-wet landscaping and use plant-safe dilutions.'],
    ['q' => 'How long does a house wash last?',     'a' => 'Typically 2–3 years before regrowth in our climate.'],
    ['q' => 'Do you need to be home?',              'a' => 'No, as long as we have water access and any gate codes.'],
    ['q' => 'Is soft washing safe for my roof?',    'a' => 'Yes — low-pressure treatment is the method asphalt-shingle manufacturers recommend. We never pressure-wash a roof.'],
];

/** Escape for safe HTML output. */
function e($s): string {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Build a photo URL from a path relative to client-photos/. */
function photo(string $rel): string {
    return ASSET_BASE . '/' . ltrim($rel, '/');
}

/** tel: link for the business phone. */
function tel_link(): string {
    return 'tel:' . BUSINESS['phone_e164'];
}

/** LocalBusiness JSON-LD, built from the business facts + services data. */
function business_jsonld(array $services = []): string {
    $b = BUSINESS;
    $data = [
        '@context'      => 'https://schema.org',
        '@type'         => ['LocalBusiness', 'HomeAndConstructionBusiness'],
        '@id'           => 'https://' . $b['domain'] . '/#business',
        'name'          => $b['name'],
        'url'           => 'https://' . $b['domain'] . '/',
        'telephone'     => $b['phone_e164'],
        'email'         => $b['email'],
        'image'         => 'https://' . $b['domain'] . photo('logo/logo_1.webp'),
        'founder'       => $b['owner'],
        'priceRange'    => '$$',
        'paymentAccepted' => $b['payments'],
        'description'   => $b['tagline'],
        'address'       => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => $b['street'],
            'addressLocality' => $b['city'],
            'addressRegion'   => $b['state'],
            'postalCode'      => $b['zip'],
            'addressCountry'  => 'US',
        ],
        'areaServed'      => array_map(fn($a) => ['@type' => 'City', 'name' => $a], $b['areas']),
        'openingHoursSpecification' => [
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'], 'opens' => '07:00', 'closes' => '18:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '08:00', 'closes' => '14:00'],
        ],
        'aggregateRating' => ['@type' => 'AggregateRating', 'ratingValue' => $b['rating'], 'reviewCount' => $b['reviews']],
    ];
    if ($services) {
        $data['hasOfferCatalog'] = [
            '@type' => 'OfferCatalog',
            'name'  => 'Exterior Cleaning Services',
            'itemListElement' => array_values(array_map(
                fn($s) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $s['name']]],
                $services
            )),
        ];
    }
    return '<script type="application/ld+json">'
         . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
         . '</script>';
}

/** FAQPage JSON-LD from the brief's FAQs. */
function faq_jsonld(): string {
    $data = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ], FAQS),
    ];
    return '<script type="application/ld+json">'
         . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
         . '</script>';
}
