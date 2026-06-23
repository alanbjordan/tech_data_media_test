<?php
/**
 * Areas — keyed by slug. The ONLY place area content lives. Add an area here
 * and (per data/index_map.php) its hub links + indexable service-in-area pages
 * appear, with sitemap entries, no other file touched.
 *
 * The `local` fields exist so service-in-area pages read like a local wrote
 * them — neighborhoods, landmarks, and what homes there actually deal with —
 * not "we serve [area]" filler.
 */

return [
    'asheville' => [
        'name'         => 'Asheville',
        'county'       => 'Buncombe County',
        'zip'          => '28801',
        'blurb'        => 'Our home base — older homes under heavy tree canopy and newer light-siding subdivisions alike.',
        'neighborhoods'=> ['Montford', 'West Asheville', 'North Asheville', 'Kenilworth', 'Haw Creek'],
        'landmarks'    => 'from the Montford historic district to the newer builds out toward Haw Creek',
        'local'        => 'Asheville\'s tree canopy is the story here. Older homes in Montford and North Asheville sit under heavy shade, so north-facing siding and shaded roofs grow algae fast — often within a year or two. Newer subdivisions toward Haw Creek and West Asheville have lighter siding that shows pollen and road film quickly each spring. Both want the soft-wash approach, not a high-pressure blast that drives water behind older cladding.',
        'climate_note' => 'heavy canopy and humidity mean algae regrowth comes quickly on shaded elevations',
        'photo'        => 'locations/Asheville_NC/Asheville_NC_1.webp',
    ],
    'hendersonville' => [
        'name'         => 'Hendersonville',
        'county'       => 'Henderson County',
        'zip'          => '28739',
        'blurb'        => 'Established neighborhoods and a lot of mature trees — a recipe for shaded-side algae.',
        'neighborhoods'=> ['Historic Downtown', 'Laurel Park', 'Flat Rock edge', 'Druid Hills'],
        'landmarks'    => 'around historic Main Street, Laurel Park, and the Flat Rock edge',
        'local'        => 'Hendersonville homes tend to be established, with mature landscaping that keeps the north and east elevations damp and shaded. That\'s exactly where the green and black growth shows up first, and exactly where high pressure does the most harm to older paint and trim. Laurel Park\'s hillside lots and the homes near Flat Rock see it on roofs as much as siding. A low-pressure wash clears it without stripping finishes.',
        'climate_note' => 'mature tree cover keeps shaded elevations damp, so growth returns on the same walls each season',
        'photo'        => 'locations/Asheville_NC/Asheville_NC_2.webp',
    ],
    'black-mountain' => [
        'name'         => 'Black Mountain',
        'county'       => 'Buncombe County',
        'zip'          => '28711',
        'blurb'        => 'Higher elevation, deep shade, and damp slopes — roofs and north walls take the brunt.',
        'neighborhoods'=> ['Downtown Black Mountain', 'Montreat edge', 'Cragmont', 'Ridgecrest'],
        'landmarks'    => 'from downtown up toward Montreat and the Ridgecrest slopes',
        'local'        => 'Up toward Montreat and Ridgecrest, the higher elevation and deep shade keep roofs and north-facing walls damp well into the day. That\'s prime territory for roof streaking and moss on shaded slopes, plus algae on siding that never gets full sun. Walking or pressure-washing those roofs is exactly what you don\'t want — a low-pressure soft wash treats the growth at the root and keeps the shingle warranty intact.',
        'climate_note' => 'elevation and shade keep surfaces damp, so roof streaking and moss are common on shaded slopes',
        'photo'        => 'locations/Asheville_NC/Asheville_NC_3.webp',
    ],
    'weaverville' => [
        'name'         => 'Weaverville',
        'county'       => 'Buncombe County',
        'zip'          => '28787',
        'blurb'        => 'Growing town just north of Asheville — mix of older homes and newer HOA subdivisions.',
        'neighborhoods'=> ['Downtown Weaverville', 'Reems Creek', 'Lake Louise area', 'newer Hamburg Mountain builds'],
        'landmarks'    => 'from downtown and Lake Louise out to the Reems Creek valley',
        'local'        => 'Weaverville mixes older homes near Lake Louise with newer HOA subdivisions out toward Reems Creek and Hamburg Mountain. The newer light-siding builds show pollen and road dust fast, and HOA standards mean owners (and managers) want them kept up. We set up recurring washes for several of these — same crew, same low-pressure method, houses that stay looking new without anyone risking a ladder.',
        'climate_note' => 'newer light-siding subdivisions show pollen and dust quickly each spring',
        'photo'        => 'locations/Asheville_NC/Asheville_NC_4.webp',
    ],
    'fletcher' => [
        'name'         => 'Fletcher',
        'county'       => 'Henderson County',
        'zip'          => '28732',
        'blurb'        => 'Between Asheville and Hendersonville — lots of newer construction and wide driveways.',
        'neighborhoods'=> ['Livingston Farms', 'Old Cane Creek', 'Fletcher Town Center area', 'Ashe Meadows'],
        'landmarks'    => 'around the Fletcher town center and the Cane Creek corridor',
        'local'        => 'Fletcher has seen a wave of newer construction along the Cane Creek corridor, which means a lot of light siding and big concrete driveways and walkways. The siding picks up pollen and road film from the nearby corridor, and the wide driveways collect oil spots and organic green on the shaded edges. It\'s a place where a house wash plus a driveway cleaning together make the whole property look brand new.',
        'climate_note' => 'newer construction with large concrete drives that collect oil and organic staining',
        'photo'        => 'locations/Asheville_NC/Asheville_NC_5.webp',
    ],
];
