<?php
/**
 * Reviews. `aggregate` drives the AggregateRating JSON-LD (computed from data,
 * not hardcoded in markup). `featured` are the four to surface; each is tagged
 * with a service + area slug so a service-in-area page can show a relevant one.
 * Headline rating stays 4.9 / 87 per the brief.
 */

return [
    'aggregate' => ['rating' => '4.9', 'count' => '87'],
    'featured'  => [
        ['quote' => 'Mike got 9 years of algae off our north-facing siding in an afternoon. Looks brand new.', 'name' => 'Karen D.', 'area' => 'hendersonville',  'service' => 'house-soft-washing', 'rating' => 5],
        ['quote' => 'Driveway looked like we\'d repoured it. Showed up on time, fair price.',                  'name' => 'Tom B.',   'area' => 'asheville',       'service' => 'concrete-cleaning',   'rating' => 5],
        ['quote' => 'The black streaks on our roof are completely gone. No pressure, no damage.',             'name' => 'Dana R.',  'area' => 'black-mountain',  'service' => 'roof-soft-washing',   'rating' => 5],
        ['quote' => 'Set up a recurring wash for our HOA. Reliable, and the houses always look great.',       'name' => 'Greg M.',  'area' => 'weaverville',     'service' => 'house-soft-washing',  'rating' => 5],
    ],
];
