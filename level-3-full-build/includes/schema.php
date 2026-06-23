<?php
/**
 * JSON-LD builders. Each returns a <script type="application/ld+json"> string.
 * AggregateRating is computed from data/reviews.php (not hardcoded).
 */

function jsonld(array $data): string {
    return '<script type="application/ld+json">'
         . json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
         . '</script>';
}

function aggregate_rating_node(): array {
    $agg = reviews()['aggregate'];
    return ['@type' => 'AggregateRating', 'ratingValue' => $agg['rating'], 'reviewCount' => $agg['count']];
}

function schema_localbusiness(): string {
    $b = BUSINESS;
    return jsonld([
        '@context'   => 'https://schema.org',
        '@type'      => ['LocalBusiness', 'HomeAndConstructionBusiness'],
        '@id'        => SITE_URL . '/#business',
        'name'       => $b['name'],
        'url'        => SITE_URL . '/',
        'telephone'  => $b['phone_e164'],
        'email'      => $b['email'],
        'image'      => asset_url('logo/logo_1.webp'),
        'founder'    => $b['owner'],
        'priceRange' => '$$',
        'paymentAccepted' => $b['payments'],
        'description'=> $b['tagline'],
        'address'    => [
            '@type' => 'PostalAddress', 'streetAddress' => $b['street'],
            'addressLocality' => $b['city'], 'addressRegion' => $b['state'],
            'postalCode' => $b['zip'], 'addressCountry' => 'US',
        ],
        'areaServed' => array_values(array_map(fn($a) => ['@type' => 'City', 'name' => $a['name']], areas())),
        'openingHoursSpecification' => [
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday','Tuesday','Wednesday','Thursday','Friday'], 'opens' => '07:00', 'closes' => '18:00'],
            ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => 'Saturday', 'opens' => '08:00', 'closes' => '14:00'],
        ],
        'aggregateRating' => aggregate_rating_node(),
    ]);
}

/** BreadcrumbList from an ordered [label => path] map. */
function schema_breadcrumbs(array $crumbs): string {
    $items = [];
    $i = 1;
    foreach ($crumbs as $label => $path) {
        $items[] = [
            '@type' => 'ListItem', 'position' => $i++,
            'name' => $label, 'item' => canonical($path),
        ];
    }
    return jsonld(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => $items]);
}

/** FAQPage from a list of ['q'=>, 'a'=>]. */
function schema_faqpage(array $faqList): string {
    return jsonld([
        '@context' => 'https://schema.org', '@type' => 'FAQPage',
        'mainEntity' => array_values(array_map(fn($f) => [
            '@type' => 'Question', 'name' => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ], $faqList)),
    ]);
}

/** Service JSON-LD for a service-in-area money page. */
function schema_service(array $svc, array $area): string {
    return jsonld([
        '@context'   => 'https://schema.org',
        '@type'      => 'Service',
        'serviceType'=> $svc['name'],
        'provider'   => ['@type' => 'LocalBusiness', '@id' => SITE_URL . '/#business', 'name' => BUSINESS['name']],
        'areaServed' => ['@type' => 'City', 'name' => $area['name'], 'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'NC']],
        'description'=> $svc['short'],
        'aggregateRating' => aggregate_rating_node(),
    ]);
}
