<?php
require_once __DIR__ . '/config.php';

if (!function_exists('hs_tour_image_url')) {
    function hs_tour_image_url(string $place): string {
        $key = strtolower(trim($place));
        $key = preg_replace('/[^a-z0-9]+/', '-', $key);
        $images = [
            'shimla' => 'shimla_1.jpg', 'shimla-manali-tour-package' => 'shimla_1.jpg',
            'shimla-sightseeing' => 'shimla_1.jpg', 'shimla-local-sightseeing' => 'shimla_1.jpg',
            'mall-road' => 'shimla_3.jpg', 'mall-road-shimla' => 'shimla_3.jpg',
            'shimla-tour-package' => 'shimla_1.jpg', 'shimla-short-break-packages' => 'shimla_1.jpg',
            'manali' => 'manali_1.jpg', 'manali-tour-package' => 'manali_1.jpg',
            'manali-sightseeing' => 'manali_1.jpg', 'manali-local-sightseeing' => 'manali_1.jpg',
            'hadimba-temple' => 'hadimba_1.jpg', 'vashisht' => 'vashisht_1.jpg',
            'manali-weekend-tour-packages' => 'manali_1.jpg',
            'kufri' => 'kufri_1.jpg', 'narkanda' => 'narkanda_1.jpg',
            'mashobra' => 'mashobra_1.jpg', 'chail' => 'chail_1.jpg',
            'solang-valley' => 'solang_valley_1.jpg', 'atal-tunnel' => 'atal_tunnel_1.jpg',
            'sissu' => 'sissu_1.jpg', 'rohtang-pass' => 'rohtang_pass_1.jpg',
            'kullu' => 'manali_1.jpg', 'kasol' => 'kasol_1.jpg', 'manikaran' => 'manikaran_1.jpg',
            'dharamshala' => 'dharamshala_1.jpg', 'dharamshala-tour-package' => 'dharamshala_1.jpg',
            'dharamshala-local-sightseeing' => 'dharamshala_1.jpg',
            'mcleod-ganj' => 'mcleodganj_1.jpg', 'mcleodganj' => 'mcleodganj_1.jpg',
            'bhagsu-waterfall' => 'bhagsu_1.jpg',
            'cricket-stadium' => 'cricket_stadium_1.jpg', 'kangra' => 'dharamshala_1.jpg',
            'dalhousie' => 'dalhousie_1.jpg', 'khajjiar' => 'khajjiar_1.jpg',
            'kinnaur' => 'kinnaur_1.jpg', 'kinnaur-tour-package' => 'kinnaur_1.jpg',
            'sangla' => 'sangla_1.jpg', 'rakcham' => 'rakcham_1.jpg',
            'chitkul' => 'chitkul_1.jpg', 'chitkul-sightseeing' => 'chitkul_1.jpg',
            'kalpa' => 'kalpa_1.jpg', 'spiti' => 'spiti_1.jpg', 'spiti-valley' => 'spiti_1.jpg',
            'spiti-valley-tour-package' => 'spiti_1.jpg',
            'spiti-family-tour-package' => 'spiti_1.jpg', 'spiti-group-tour-package' => 'spiti_1.jpg',
            'kaza' => 'kaza_1.jpg', 'key-monastery' => 'key_monastery_1.jpg',
            'nako-lake' => 'nako_1.jpg', 'tabo' => 'tabo_1.jpg',
            'chicham-bridge' => 'chicham_bridge_1.jpg', 'lahaul' => 'spiti_1.jpg',
            'chandratal' => 'spiti_1.jpg', 'amritsar' => 'dharamshala_1.jpg',
            'river-rafting-manali' => 'river_rafting.jpg', 'paragliding-bir' => 'paragliding_1.jpg',
            'trekking-camping-spiti' => 'trekking_1.jpg', 'skiing-kufri' => 'Skiing & Snowboarding.jpg',
            'atv-rides-manali' => 'atv_rides.jpg', 'taxi-tempo' => 'tempo_traveller.jpg',
            'himachal-honeymoon-package' => 'shimla_3.jpg',
            'complete-himachal-tour-packages' => 'shimla_1.jpg',
            'grand-himachal-tour-with-amritsar' => 'shimla_1.jpg',
            'mesmerising-himachal-tour-packages' => 'shimla_1.jpg',
            'dharamshala-mcleodganj-tour-packages' => 'dharamshala_1.jpg',
            'dharamshala-dalhousie-amritsar-tour-packages' => 'dharamshala_1.jpg',
        ];
        $filename = $images[$key] ?? 'shimla_1.jpg';
        $base = rtrim(str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        return ($base === '' ? '' : $base) . '/assets/popular-destinations/' . rawurlencode($filename);
    }
}


$tourDetails = [
    'shimla-sightseeing' => [
        'title' => 'Shimla Sightseeing',
        'price' => '₹10,000',
        'old_price' => '',
        'duration' => '3 Days',
        'destinations' => '5 Destinations',
        'image' => 'Image-54-600x471.webp',
        'location' => 'Shimla',
        'category' => 'Sightseeing',
        'route' => 'Shimla - Kufri - Narkanda - Mashobra - Chail',
        'map' => [['Shimla', 31.1048, 77.1734], ['Kufri', 31.0982, 77.2674], ['Narkanda', 31.2579, 77.4619], ['Mashobra', 31.1294, 77.2292], ['Chail', 30.9676, 77.1912], ['Shimla', 31.1048, 77.1734]],
        'about' => 'A 3-day Shimla sightseeing plan with comfortable taxi options. Starting price is for Sedan at ₹10,000. Ertiga ₹14,000, Innova ₹17,000, Tempo ₹20,000 and 4x4 ₹24,000 are available on request.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '01 Day'], ['Kufri', 'Image-49-600x471.webp', '01 Day'], ['Narkanda', 'Image-43-1-600x471.webp', '01 Day']],
        'highlights' => ['Shimla Mall Road and Ridge visit.', 'Kufri sightseeing and viewpoints.', 'Narkanda scenic drive.', 'Mashobra and Chail peaceful forest route.', 'Vehicle choices from Sedan to 4x4.'],
        'itinerary' => [
            ['Day-01', 'Shimla Local Sightseeing', 'Cover Mall Road, Ridge, Church, Jakhu and nearby viewpoints.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Local sightseeing', 'Not included', 'Own stay'],
            ['Day-02', 'Kufri and Mashobra', 'Enjoy Kufri, Green Valley and Mashobra with scenic photo stops.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Sightseeing, viewpoints', 'Not included', 'Own stay'],
            ['Day-03', 'Narkanda and Chail', 'Drive through pine forests towards Narkanda and Chail before returning to Shimla.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Scenic drive', 'Not included', 'Own stay'],
        ],
    ],
    'manali-sightseeing' => [
        'title' => 'Manali Sightseeing',
        'price' => '₹12,000',
        'old_price' => '',
        'duration' => '3 Days',
        'destinations' => '5 Destinations',
        'image' => 'experience-14-650x400.webp',
        'location' => 'Manali',
        'category' => 'Sightseeing',
        'route' => 'Manali - Solang Valley - Atal Tunnel - Sissu - Kullu',
        'map' => [['Manali', 32.2432, 77.1892], ['Solang Valley', 32.3150, 77.1570], ['Atal Tunnel', 32.3630, 77.1330], ['Sissu', 32.4830, 77.1246], ['Kullu', 31.9579, 77.1095], ['Manali', 32.2432, 77.1892]],
        'about' => 'A 3-day Manali sightseeing package with taxi options. Starting price is Sedan at ₹12,000. Ertiga ₹16,000, Innova ₹18,000, Tempo ₹22,000 and 4x4 ₹25,000 are available.',
        'locations' => [['Manali', 'Image-50-1-600x471.webp', '01 Day'], ['Solang Valley', 'Image-52-2-600x471.webp', '01 Day'], ['Sissu', 'Image-60-600x471.webp', '01 Day']],
        'highlights' => ['Manali local sightseeing.', 'Solang Valley excursion.', 'Atal Tunnel and Sissu drive.', 'Kullu valley visit.', 'Flexible vehicle options for family and group travel.'],
        'itinerary' => [
            ['Day-01', 'Manali Local Sightseeing', 'Visit Hadimba Temple, Vashisht, Club House, Tibetan Monastery and Mall Road.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Temple visit, market visit', 'Not included', 'Own stay'],
            ['Day-02', 'Solang Valley', 'Enjoy Solang Valley sightseeing and optional adventure activities.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Valley sightseeing', 'Not included', 'Own stay'],
            ['Day-03', 'Atal Tunnel, Sissu and Kullu', 'Drive through Atal Tunnel to Sissu and return with Kullu valley stops.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Tunnel drive, valley views', 'Not included', 'Own stay'],
        ],
    ],
    'shimla-local-sightseeing' => [
        'title' => 'Shimla Local Sightseeing',
        'price' => '₹2,000',
        'old_price' => '',
        'duration' => '01 Day',
        'destinations' => '1 Destination',
        'image' => 'Image-53-600x471.webp',
        'location' => 'Shimla',
        'category' => 'One Day Trip',
        'route' => 'Shimla - Mall Road - Ridge - Jakhu - Shimla',
        'map' => [['Shimla', 31.1048, 77.1734], ['Mall Road', 31.1042, 77.1730], ['The Ridge', 31.1048, 77.1737], ['Jakhu Temple', 31.1027, 77.1822], ['Shimla', 31.1048, 77.1734]],
        'about' => 'A one-day Shimla local sightseeing taxi plan. Sedan starts at ₹2,000, Ertiga ₹3,000, Innova ₹5,000 and Tempo ₹5,500.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '01 Day'], ['Mall Road', 'shimla_3.jpg', 'Evening'], ['Jakhu', 'Image-49-600x471.webp', 'Half Day']],
        'highlights' => ['Shimla local sightseeing.', 'Mall Road, Ridge and Church area.', 'Jakhu Temple visit.', 'Flexible pickup and drop.', 'Sedan, Ertiga, Innova and Tempo options.'],
        'itinerary' => [
            ['Day-01', 'Shimla Local Sightseeing', 'Pickup from Shimla and cover the main local attractions with comfortable taxi service.', 'Sedan/Ertiga/Innova/Tempo', 'Local sightseeing', 'Not included', 'Own stay'],
        ],
    ],
    'manali-local-sightseeing' => [
        'title' => 'Manali Local Sightseeing',
        'price' => '₹2,000',
        'old_price' => '',
        'duration' => '01 Day',
        'destinations' => '1 Destination',
        'image' => 'Image-50-1-600x471.webp',
        'location' => 'Manali',
        'category' => 'One Day Trip',
        'route' => 'Manali - Hadimba Temple - Vashisht - Mall Road - Manali',
        'map' => [['Manali', 32.2432, 77.1892], ['Hadimba Temple', 32.2481, 77.1807], ['Vashisht', 32.2635, 77.1886], ['Mall Road Manali', 32.2426, 77.1892], ['Manali', 32.2432, 77.1892]],
        'about' => 'A one-day Manali local sightseeing taxi plan. Sedan starts at ₹2,000, Ertiga ₹3,000, Innova ₹5,500 and Tempo ₹6,000.',
        'locations' => [['Manali', 'Image-50-1-600x471.webp', '01 Day'], ['Hadimba Temple', 'hadimba_1.jpg', 'Half Day'], ['Vashisht', 'vashisht_1.jpg', 'Half Day']],
        'highlights' => ['Manali local sightseeing.', 'Hadimba Temple and Vashisht visit.', 'Mall Road and local market time.', 'Flexible pickup and drop.', 'Sedan, Ertiga, Innova and Tempo options.'],
        'itinerary' => [
            ['Day-01', 'Manali Local Sightseeing', 'Pickup from Manali and cover Hadimba Temple, Vashisht, Club House, Tibetan Monastery and Mall Road.', 'Sedan/Ertiga/Innova/Tempo', 'Temple visit, local sightseeing', 'Not included', 'Own stay'],
        ],
    ],
    'dharamshala-local-sightseeing' => [
        'title' => 'Dharamshala Local Sightseeing',
        'price' => '₹15,000',
        'old_price' => '',
        'duration' => '3 Days',
        'destinations' => '4 Destinations',
        'image' => 'Image-58-600x471.webp',
        'location' => 'Dharamshala',
        'category' => 'Sightseeing',
        'route' => 'Dharamshala - Mcleod Ganj - Bhagsu Waterfall - Cricket Stadium',
        'map' => [['Dharamshala', 32.2190, 76.3234], ['Mcleodganj', 32.2426, 76.3213], ['Bhagsu Waterfall', 32.2441, 76.3324], ['HPCA Stadium', 32.1976, 76.3259], ['Dharamshala', 32.2190, 76.3234]],
        'about' => 'A Dharamshala sightseeing taxi package. Sedan starts at ₹15,000, Ertiga ₹18,000, Innova ₹22,000 and Tempo ₹26,000.',
        'locations' => [['Dharamshala', 'Image-58-600x471.webp', '01 Day'], ['Mcleod Ganj', 'Image-59-600x471.webp', '01 Day'], ['Bhagsu Waterfall', 'Image-61-600x471.webp', '01 Day']],
        'highlights' => ['Mcleod Ganj local sightseeing.', 'Bhagsu Waterfall and temple.', 'Cricket Stadium visit.', 'Comfortable taxi transfers.', 'Sedan, Ertiga, Innova and Tempo options.'],
        'itinerary' => [
            ['Day-01', 'Dharamshala Local Sightseeing', 'Cover Dharamshala local points and HPCA Cricket Stadium.', 'Sedan/Ertiga/Innova/Tempo', 'Sightseeing', 'Not included', 'Own stay'],
            ['Day-02', 'Mcleod Ganj', 'Visit Dalai Lama Temple, market and nearby viewpoints.', 'Sedan/Ertiga/Innova/Tempo', 'Temple visit, market', 'Not included', 'Own stay'],
            ['Day-03', 'Bhagsu Waterfall', 'Enjoy Bhagsu temple, waterfall and local cafes before drop.', 'Sedan/Ertiga/Innova/Tempo', 'Waterfall visit', 'Not included', 'Own stay'],
        ],
    ],
    'chitkul-sightseeing' => [
        'title' => 'Chitkul Sightseeing',
        'price' => '₹18,000',
        'old_price' => '',
        'duration' => '3 Days',
        'destinations' => '4 Destinations',
        'image' => 'Image-56-1-600x471.webp',
        'location' => 'Kinnaur',
        'category' => 'Sightseeing',
        'route' => 'Shimla - Sangla - Rakcham - Chitkul - Shimla',
        'map' => [['Shimla', 31.1048, 77.1734], ['Sangla', 31.4227, 78.2624], ['Rakcham', 31.3909, 78.3481], ['Chitkul', 31.3507, 78.4367], ['Shimla', 31.1048, 77.1734]],
        'about' => 'A 3-day Chitkul sightseeing taxi plan. Sedan starts at ₹18,000, Ertiga ₹22,000, Innova ₹26,000, Tempo ₹28,000 and 4x4 ₹32,000.',
        'locations' => [['Sangla', 'Image-43-2-600x471.webp', '01 Day'], ['Rakcham', 'Image-45-600x471.webp', '01 Day'], ['Chitkul', 'Image-56-1-600x471.webp', '01 Day']],
        'highlights' => ['Sangla valley drive.', 'Rakcham scenic halt.', 'Chitkul last village visit.', 'Kinnaur mountain roads.', 'Sedan, Ertiga, Innova, Tempo and 4x4 options.'],
        'itinerary' => [
            ['Day-01', 'Shimla to Sangla', 'Pickup from Shimla and drive towards Sangla with scenic halts.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Valley drive', 'Not included', 'Own stay'],
            ['Day-02', 'Rakcham and Chitkul', 'Explore Rakcham and Chitkul village with Baspa valley views.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Village visit, views', 'Not included', 'Own stay'],
            ['Day-03', 'Return to Shimla', 'Drive back to Shimla with photo stops on the way.', 'Sedan/Ertiga/Innova/Tempo/4x4', 'Return transfer', 'Not included', 'Own stay'],
        ],
    ],
    'shimla-manali-tour-package' => [
        'title' => 'Shimla Manali Tour Package',
        'price' => '₹12,999',
        'old_price' => '₹16,999',
        'duration' => '5 Night 6 Days',
        'destinations' => '6 Destinations',
        'image' => 'Image-52-1-600x471.webp',
        'route' => 'Delhi - Shimla - Kufri - Kullu - Manali - Rohtang Pass - Delhi',
        'map' => [['Delhi', 28.6139, 77.2090], ['Shimla', 31.1048, 77.1734], ['Kufri', 31.0982, 77.2674], ['Kullu', 31.9579, 77.1095], ['Manali', 32.2432, 77.1892], ['Rohtang Pass', 32.3715, 77.2460], ['Delhi', 28.6139, 77.2090]],
        'about' => 'Explore Shimla and Manali in 6 days with hotels, sightseeing, meals and transfers included. This package blends colonial charm, mountain views, snow activities, valleys, temples and comfortable Himachal hospitality.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Kufri', 'Image-49-600x471.webp', '01 Day'], ['Manali', 'Image-50-1-600x471.webp', '03 Days']],
        'highlights' => ['Shimla Mall Road and Ridge sightseeing.', 'Kufri excursion with mountain views and adventure activities.', 'Kullu valley drive with river and shawl factory visit.', 'Manali local sightseeing covering Hadimba Temple and Vashisht.', 'Rohtang Pass or Solang Valley snow-point excursion as per permit/weather.'],
        'itinerary' => [
            ['Day-01', 'Delhi to Shimla', 'Pickup from Delhi and scenic drive to Shimla. Check in to hotel and enjoy leisure time at Mall Road.', 'Car', 'Sightseeing, Mall Road walk', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Shimla and Kufri Sightseeing', 'Visit Kufri, Green Valley, Ridge, Church and local market before returning to hotel.', 'Car', 'Kufri excursion, local sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Shimla to Manali via Kullu', 'Drive towards Manali through Kullu valley with photo stops, river views and local shopping.', 'Car', 'Kullu sightseeing, valley drive', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-04', 'Manali Local Sightseeing', 'Cover Hadimba Temple, Vashisht, Club House, Tibetan Monastery and Mall Road.', 'Car', 'Temple visit, market visit', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-05', 'Rohtang Pass / Solang Valley', 'Enjoy snow activities and mountain adventure at Rohtang Pass or Solang Valley.', 'Car', 'Snow activities, adventure sports', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-06', 'Manali to Delhi Departure', 'Check out and drive back to Delhi with beautiful memories of Himachal.', 'Car', 'Departure transfer', 'Breakfast', 'Departure'],
        ],
    ],
    'manali-tour-package' => [
        'title' => 'Manali Tour Package',
        'price' => '₹8,999',
        'old_price' => '₹11,999',
        'duration' => '3 Nights 4 Days',
        'destinations' => '5 Destinations',
        'image' => 'Image-50-1-600x471.webp',
        'route' => 'Delhi/Chandigarh - Manali - Solang Valley - Kullu - Kasol - Manikaran - Jibhi - Delhi/Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Manali', 32.2432, 77.1892], ['Solang Valley', 32.3150, 77.1570], ['Kullu', 31.9579, 77.1095], ['Kasol', 32.0090, 77.3150], ['Manikaran', 32.0275, 77.3483], ['Jibhi', 31.6040, 77.3537], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'Explore Manali magic in 4 days with hotels, sightseeing, meals and transfers. This trip is planned to cover the best of Manali, Solang Valley, Kullu, Kasol and Manikaran.',
        'locations' => [['Manali', 'Image-50-1-600x471.webp', '02 Days'], ['Solang Valley', 'Image-52-2-600x471.webp', '01 Day'], ['Kasol', 'Image-56-600x471.webp', '01 Day']],
        'highlights' => ['Comfortable pickup from Delhi or Chandigarh.', 'Manali local sightseeing with temples and markets.', 'Solang Valley adventure activities.', 'Kullu and Kasol valley visit.', 'Manikaran Sahib and hot spring stop.'],
        'itinerary' => [
            ['Day-01', 'Arrival in Manali', 'Pickup and drive to Manali. Check in to hotel and relax after the journey.', 'Car', 'Arrival, leisure', 'Dinner', 'Manali Hotel'],
            ['Day-02', 'Manali Local Tour', 'Visit Hadimba Temple, Vashisht, Club House, Van Vihar and Mall Road.', 'Car', 'Local sightseeing', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-03', 'Solang Valley and Kullu', 'Enjoy Solang Valley adventure activities and Kullu river valley sightseeing.', 'Car', 'Adventure, valley tour', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-04', 'Kasol, Manikaran and Departure', 'Visit Kasol and Manikaran before departure to Delhi or Chandigarh.', 'Car', 'Kasol, Manikaran', 'Breakfast', 'Departure'],
        ],
    ],
    'complete-himachal-tour-packages' => [
        'title' => 'Complete Himachal Tour Packages',
        'price' => '₹19,999',
        'old_price' => '₹25,999',
        'duration' => '8 Nights 9 Days',
        'destinations' => '7 Destinations',
        'image' => 'Image-52-2-600x471.webp',
        'route' => 'Delhi/Chandigarh - Manali - Solang Valley - Kasol - Manikaran - Shimla - Kufri - Delhi/Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Shimla', 31.1048, 77.1734], ['Kufri', 31.0982, 77.2674], ['Manali', 32.2432, 77.1892], ['Solang Valley', 32.3150, 77.1570], ['Kasol', 32.0090, 77.3150], ['Manikaran', 32.0275, 77.3483], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'Discover the best of Himachal in 9 days. Enjoy Manali thrills, Shimla charm, valley drives, hill-station stays and a relaxed itinerary covering the most loved destinations.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Manali', 'Image-50-1-600x471.webp', '04 Days'], ['Kasol', 'Image-56-600x471.webp', '01 Day']],
        'highlights' => ['Complete Himachal sightseeing route.', 'Shimla, Kufri, Manali, Solang, Kasol and Manikaran included.', 'Hotel, meals and pickup n drop facilities.', 'Flexible family and honeymoon-friendly package.', 'Round the clock support during travel.'],
        'itinerary' => [
            ['Day-01', 'Delhi/Chandigarh to Shimla', 'Pickup and drive to Shimla. Evening free for Mall Road.', 'Car', 'Transfer, leisure', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Shimla Kufri Tour', 'Explore Kufri, Green Valley, Ridge and local landmarks.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Shimla to Manali', 'Drive to Manali through Kullu valley with scenic stops.', 'Car', 'Valley drive', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-04', 'Manali Local Tour', 'Hadimba Temple, Vashisht, Club House and Mall Road.', 'Car', 'Local tour', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-05', 'Solang Valley', 'Adventure day at Solang Valley.', 'Car', 'Adventure activities', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-06', 'Kasol Manikaran', 'Visit Kasol, Parvati Valley and Manikaran Sahib.', 'Car', 'Valley sightseeing', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-07', 'Leisure Day', 'Free day for shopping, cafe hopping and optional activities.', 'Car', 'Leisure', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-08', 'Return Journey', 'Start return journey with comfort stops.', 'Car', 'Transfer', 'Breakfast', 'Enroute Stay/Departure'],
            ['Day-09', 'Drop', 'Final drop at Delhi or Chandigarh.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'shimla-tour-package' => [
        'title' => 'Shimla Tour Package',
        'price' => '₹6,999',
        'old_price' => '₹9,999',
        'duration' => '2 Night 3 Days',
        'destinations' => '3 Destinations',
        'image' => 'Image-54-600x471.webp',
        'route' => 'Shimla - Kufri - Dalhousie - Manali - Shimla',
        'map' => [['Shimla', 31.1048, 77.1734], ['Kufri', 31.0982, 77.2674], ['Dalhousie', 32.5387, 75.9710], ['Manali', 32.2432, 77.1892], ['Shimla', 31.1048, 77.1734]],
        'about' => 'Discover Shimla charm with stunning views, colonial architecture, Mall Road walks, Kufri sightseeing and cozy retreats.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Kufri', 'Image-49-600x471.webp', '01 Day'], ['Mall Road', 'shimla_3.jpg', 'Evening']],
        'highlights' => ['Shimla Mall Road and Ridge.', 'Kufri sightseeing.', 'Colonial church and local markets.', 'Hotel, food and pickup n drop.', 'Short break package for families and couples.'],
        'itinerary' => [
            ['Day-01', 'Arrival in Shimla', 'Arrive in Shimla, check in and enjoy Mall Road in the evening.', 'Car', 'Arrival, Mall Road', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Kufri and Shimla Local', 'Visit Kufri, Green Valley, Ridge and Christ Church.', 'Car', 'Kufri, local sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Departure', 'Breakfast, checkout and departure transfer.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'dharamshala-tour-package' => [
        'title' => 'Dharamshala Tour Package',
        'price' => '₹14,999',
        'old_price' => '₹18,999',
        'duration' => '5 Night 6 Days',
        'destinations' => '4 Destinations',
        'image' => 'Image-56-600x471.webp',
        'route' => 'Chandigarh - Dharamshala - Dalhousie - Khajjiar - Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Dharamshala', 32.2190, 76.3234], ['Dalhousie', 32.5387, 75.9710], ['Khajjiar', 32.5479, 76.0590], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'Immerse yourself in Tibetan culture, monasteries, pine valleys, Dalhousie charm and Khajjiar meadows in one scenic Himachal tour.',
        'locations' => [['Dharamshala', 'Image-58-600x471.webp', '02 Days'], ['Dalhousie', 'Image-59-600x471.webp', '02 Days'], ['Khajjiar', 'Image-60-600x471.webp', '01 Day']],
        'highlights' => ['Dharamshala and Mcleodganj sightseeing.', 'Dalhousie colonial hill-station experience.', 'Khajjiar meadow excursion.', 'Hotel, meals and transfers included.', 'Cultural and nature-focused itinerary.'],
        'itinerary' => [
            ['Day-01', 'Chandigarh to Dharamshala', 'Pickup and drive to Dharamshala. Check in and relax.', 'Car', 'Transfer', 'Dinner', 'Dharamshala Hotel'],
            ['Day-02', 'Dharamshala Mcleodganj', 'Visit Dalai Lama Temple, Bhagsu Nag, Naddi and local market.', 'Car', 'Monastery, market', 'Breakfast, Dinner', 'Dharamshala Hotel'],
            ['Day-03', 'Dharamshala to Dalhousie', 'Drive to Dalhousie with scenic mountain views.', 'Car', 'Transfer, leisure', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-04', 'Khajjiar Excursion', 'Visit Khajjiar, known as mini Switzerland of India.', 'Car', 'Khajjiar sightseeing', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-05', 'Dalhousie Local', 'Explore churches, Panchpula and local walking areas.', 'Car', 'Local sightseeing', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-06', 'Departure to Chandigarh', 'Checkout and drive back to Chandigarh.', 'Car', 'Departure transfer', 'Breakfast', 'Departure'],
        ],
    ],
    'spiti-group-tour-package' => [
        'title' => 'Spiti Group Tour Package',
        'price' => '₹24,999',
        'old_price' => '₹31,999',
        'duration' => 'Custom Tour',
        'destinations' => '6 Destinations',
        'image' => 'Image-45-600x471.webp',
        'route' => 'Kinnaur - Lahaul - Spiti - Chamba - Dharamshala',
        'map' => [['Shimla', 31.1048, 77.1734], ['Kinnaur', 31.6050, 78.4752], ['Kaza Spiti', 32.2253, 78.0716], ['Lahaul', 32.5728, 77.0256], ['Chamba', 32.5534, 76.1258], ['Dharamshala', 32.2190, 76.3234]],
        'about' => 'A rugged group journey through high-altitude valleys, monasteries, cold desert landscapes and remote Himachal villages.',
        'locations' => [['Kinnaur', 'Image-43-2-600x471.webp', '02 Days'], ['Spiti Valley', 'Image-45-600x471.webp', '04 Days'], ['Lahaul', 'Image-61-600x471.webp', '02 Days']],
        'highlights' => ['Spiti Valley cold desert route.', 'Monastery visits and high-altitude villages.', 'Kinnaur and Lahaul scenic drives.', 'Group-friendly itinerary with support team.', 'Flexible departures and custom planning.'],
        'itinerary' => [
            ['Day-01', 'Start From Shimla/Manali', 'Meet the group and begin the mountain drive.', 'Tempo Traveller/Car', 'Group briefing, transfer', 'Dinner', 'Hotel/Homestay'],
            ['Day-02', 'Kinnaur Valley', 'Explore Kinnaur valley and scenic viewpoints.', 'Tempo Traveller/Car', 'Valley sightseeing', 'Breakfast, Dinner', 'Hotel/Homestay'],
            ['Day-03', 'Enter Spiti', 'Drive towards Spiti through high-altitude terrain.', 'Tempo Traveller/Car', 'Road trip, photo stops', 'Breakfast, Dinner', 'Homestay'],
            ['Day-04', 'Spiti Local', 'Visit monasteries, villages and viewpoints.', 'Tempo Traveller/Car', 'Monastery, village walk', 'Breakfast, Dinner', 'Homestay'],
            ['Day-05', 'Adventure Day', 'Explore remote areas and optional activities as per route.', 'Tempo Traveller/Car', 'Adventure, sightseeing', 'Breakfast, Dinner', 'Homestay'],
        ],
    ],
];

$tourDetails += [
    'grand-himachal-tour-with-amritsar' => [
        'title' => 'Grand Himachal Tour with Amritsar',
        'price' => '₹24,999',
        'old_price' => '₹31,999',
        'duration' => '9 Nights 10 Days',
        'destinations' => '7 Destinations',
        'image' => 'Image-57-600x471.webp',
        'route' => 'Delhi - Shimla - Manali - Dharamshala - Dalhousie - Amritsar - Delhi',
        'map' => [['Delhi', 28.6139, 77.2090], ['Shimla', 31.1048, 77.1734], ['Manali', 32.2432, 77.1892], ['Dharamshala', 32.2190, 76.3234], ['Dalhousie', 32.5387, 75.9710], ['Amritsar', 31.6340, 74.8723], ['Delhi', 28.6139, 77.2090]],
        'about' => 'A grand Himachal journey covering Shimla, Manali, Dharamshala, Dalhousie and Amritsar with comfortable hotels, sightseeing, meals and transfers.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Manali', 'Image-50-1-600x471.webp', '03 Days'], ['Amritsar', 'Image-57-600x471.webp', '01 Day']],
        'highlights' => ['Shimla and Kufri sightseeing.', 'Manali local tour and Solang Valley.', 'Dharamshala monastery and Mcleodganj.', 'Dalhousie and Khajjiar excursion.', 'Golden Temple visit in Amritsar.'],
        'itinerary' => [
            ['Day-01', 'Delhi to Shimla', 'Pickup from Delhi and drive to Shimla. Evening free for leisure.', 'Car', 'Transfer, Mall Road', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Shimla Kufri', 'Visit Kufri, Ridge, Christ Church and local market.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Shimla to Manali', 'Drive to Manali via Kullu valley.', 'Car', 'Valley drive', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-04', 'Manali Local', 'Visit Hadimba Temple, Vashisht and Mall Road.', 'Car', 'Local tour', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-05', 'Solang Valley', 'Enjoy adventure activities at Solang Valley.', 'Car', 'Adventure activities', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-06', 'Manali to Dharamshala', 'Scenic drive towards Dharamshala.', 'Car', 'Transfer', 'Breakfast, Dinner', 'Dharamshala Hotel'],
            ['Day-07', 'Dharamshala to Dalhousie', 'Visit Mcleodganj and continue to Dalhousie.', 'Car', 'Monastery, transfer', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-08', 'Khajjiar Excursion', 'Explore Khajjiar and Dalhousie local points.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-09', 'Dalhousie to Amritsar', 'Drive to Amritsar and visit Golden Temple.', 'Car', 'Golden Temple', 'Breakfast, Dinner', 'Amritsar Hotel'],
            ['Day-10', 'Amritsar to Delhi', 'Checkout and return to Delhi.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'mesmerising-himachal-tour-packages' => [
        'title' => 'Mesmerising Himachal Tour Packages',
        'price' => '₹18,999',
        'old_price' => '₹23,999',
        'duration' => '7 Nights 8 Days',
        'destinations' => '5 Destinations',
        'image' => 'Image-58-600x471.webp',
        'route' => 'Chandigarh - Shimla - Manali - Dharamshala - Dalhousie - Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Shimla', 31.1048, 77.1734], ['Manali', 32.2432, 77.1892], ['Dharamshala', 32.2190, 76.3234], ['Dalhousie', 32.5387, 75.9710], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'A scenic Himachal package designed for travelers who want mountain towns, valleys, culture, food and relaxed sightseeing in one balanced itinerary.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Manali', 'Image-50-1-600x471.webp', '03 Days'], ['Dalhousie', 'Image-59-600x471.webp', '02 Days']],
        'highlights' => ['Shimla, Kufri and Mall Road.', 'Manali temples and Solang Valley.', 'Dharamshala and Mcleodganj culture.', 'Dalhousie hill-station experience.', 'Hotels, meals and transfers included.'],
        'itinerary' => [
            ['Day-01', 'Chandigarh to Shimla', 'Pickup and drive to Shimla.', 'Car', 'Transfer', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Shimla Sightseeing', 'Visit Kufri, Ridge and local markets.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Shimla to Manali', 'Drive to Manali via Kullu.', 'Car', 'Valley drive', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-04', 'Manali Local', 'Cover Hadimba Temple, Vashisht and Mall Road.', 'Car', 'Local tour', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-05', 'Solang Valley', 'Adventure and snow activities as per season.', 'Car', 'Adventure', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-06', 'Manali to Dharamshala', 'Transfer to Dharamshala.', 'Car', 'Transfer', 'Breakfast, Dinner', 'Dharamshala Hotel'],
            ['Day-07', 'Dharamshala to Dalhousie', 'Mcleodganj sightseeing and drive to Dalhousie.', 'Car', 'Culture tour', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-08', 'Departure', 'Return to Chandigarh.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'dharamshala-mcleodganj-tour-packages' => [
        'title' => 'Dharamshala Mcleodganj Tour Packages',
        'price' => '₹9,999',
        'old_price' => '₹12,999',
        'duration' => '3 Nights 4 Days',
        'destinations' => '4 Destinations',
        'image' => 'Image-59-600x471.webp',
        'route' => 'Chandigarh - Dharamshala - Mcleodganj - Kangra - Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Dharamshala', 32.2190, 76.3234], ['Mcleodganj', 32.2426, 76.3213], ['Kangra', 32.0998, 76.2691], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'A culture-rich Dharamshala and Mcleodganj package with monasteries, mountain viewpoints, waterfalls, markets and relaxed Himachali hospitality.',
        'locations' => [['Dharamshala', 'Image-58-600x471.webp', '02 Days'], ['Mcleodganj', 'Image-59-600x471.webp', '01 Day'], ['Kangra', 'Image-61-600x471.webp', '01 Day']],
        'highlights' => ['Dalai Lama Temple visit.', 'Bhagsu Nag waterfall and market.', 'Naddi sunset point.', 'Kangra local sightseeing.', 'Pickup, drop, hotel and meals included.'],
        'itinerary' => [
            ['Day-01', 'Chandigarh to Dharamshala', 'Pickup and drive to Dharamshala.', 'Car', 'Transfer', 'Dinner', 'Dharamshala Hotel'],
            ['Day-02', 'Mcleodganj Local', 'Visit Dalai Lama Temple, Bhagsu Nag and local market.', 'Car', 'Monastery, market', 'Breakfast, Dinner', 'Dharamshala Hotel'],
            ['Day-03', 'Kangra and Naddi', 'Explore Kangra and Naddi viewpoints.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Dharamshala Hotel'],
            ['Day-04', 'Departure', 'Checkout and return to Chandigarh.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'manali-weekend-tour-packages' => [
        'title' => 'Manali Weekend Tour Packages',
        'price' => '₹6,499',
        'old_price' => '₹8,999',
        'duration' => '2 Nights 3 Days',
        'destinations' => '3 Destinations',
        'image' => 'Image-60-600x471.webp',
        'route' => 'Delhi/Chandigarh - Manali - Solang Valley - Delhi/Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Manali', 32.2432, 77.1892], ['Solang Valley', 32.3150, 77.1570], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'A quick Manali weekend escape with comfortable stay, local sightseeing, Solang Valley adventure and convenient transfers.',
        'locations' => [['Manali', 'Image-50-1-600x471.webp', '02 Days'], ['Solang Valley', 'Image-52-2-600x471.webp', '01 Day'], ['Kullu', 'Image-43-1-600x471.webp', 'Enroute']],
        'highlights' => ['Short and budget-friendly weekend plan.', 'Manali local sightseeing.', 'Solang Valley adventure.', 'Hotel and meals included.', 'Best for friends, couples and families.'],
        'itinerary' => [
            ['Day-01', 'Arrival in Manali', 'Pickup and check in to hotel.', 'Car', 'Transfer, leisure', 'Dinner', 'Manali Hotel'],
            ['Day-02', 'Manali and Solang', 'Local sightseeing and Solang Valley excursion.', 'Car', 'Adventure, sightseeing', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-03', 'Departure', 'Checkout and return journey.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'dharamshala-dalhousie-amritsar-tour-packages' => [
        'title' => 'Dharamshala Dalhousie Amritsar Tour Packages',
        'price' => '₹16,999',
        'old_price' => '₹21,999',
        'duration' => '6 Nights 7 Days',
        'destinations' => '5 Destinations',
        'image' => 'Image-61-600x471.webp',
        'route' => 'Chandigarh - Dharamshala - Dalhousie - Khajjiar - Amritsar',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Dharamshala', 32.2190, 76.3234], ['Dalhousie', 32.5387, 75.9710], ['Khajjiar', 32.5479, 76.0590], ['Amritsar', 31.6340, 74.8723]],
        'about' => 'A beautiful combination of Tibetan culture, Dalhousie charm, Khajjiar meadows and Amritsar heritage.',
        'locations' => [['Dharamshala', 'Image-58-600x471.webp', '02 Days'], ['Dalhousie', 'Image-59-600x471.webp', '02 Days'], ['Amritsar', 'Image-57-600x471.webp', '01 Day']],
        'highlights' => ['Dharamshala and Mcleodganj sightseeing.', 'Dalhousie and Khajjiar excursion.', 'Golden Temple visit.', 'Hotels, meals and transfers.', 'Great for group and family travel.'],
        'itinerary' => [
            ['Day-01', 'Chandigarh to Dharamshala', 'Pickup and transfer to Dharamshala.', 'Car', 'Transfer', 'Dinner', 'Dharamshala Hotel'],
            ['Day-02', 'Dharamshala Local', 'Visit Mcleodganj and local attractions.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Dharamshala Hotel'],
            ['Day-03', 'Dharamshala to Dalhousie', 'Drive to Dalhousie.', 'Car', 'Transfer', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-04', 'Khajjiar Excursion', 'Visit Khajjiar and Dalhousie local points.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Dalhousie Hotel'],
            ['Day-05', 'Dalhousie to Amritsar', 'Drive to Amritsar and check in.', 'Car', 'Transfer', 'Breakfast, Dinner', 'Amritsar Hotel'],
            ['Day-06', 'Amritsar Sightseeing', 'Visit Golden Temple and nearby attractions.', 'Car', 'Heritage tour', 'Breakfast, Dinner', 'Amritsar Hotel'],
            ['Day-07', 'Departure', 'Checkout and drop.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'shimla-short-break-packages' => [
        'title' => 'Shimla Short Break Packages',
        'price' => '₹6,999',
        'old_price' => '₹9,999',
        'duration' => '2 Nights 3 Days',
        'destinations' => '3 Destinations',
        'image' => 'Image-43-1-600x471.webp',
        'route' => 'Delhi/Chandigarh - Shimla - Kufri - Delhi/Chandigarh',
        'map' => [['Chandigarh', 30.7333, 76.7794], ['Shimla', 31.1048, 77.1734], ['Kufri', 31.0982, 77.2674], ['Chandigarh', 30.7333, 76.7794]],
        'about' => 'A compact Shimla short break for travelers who want a quick mountain refresh with Kufri, Mall Road and comfortable hotel stay.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Kufri', 'Image-49-600x471.webp', '01 Day'], ['Mall Road', 'shimla_3.jpg', 'Evening']],
        'highlights' => ['Shimla Mall Road.', 'Kufri sightseeing.', 'Short break itinerary.', 'Hotel, meals and transfer.', 'Budget-friendly mountain escape.'],
        'itinerary' => [
            ['Day-01', 'Arrival in Shimla', 'Pickup, check in and Mall Road visit.', 'Car', 'Transfer, leisure', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Kufri and Local Shimla', 'Explore Kufri and Shimla local landmarks.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Departure', 'Checkout and drop.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'himachal-pradesh-honeymoon-packages' => [
        'title' => 'Himachal Pradesh Honeymoon Packages',
        'price' => '₹17,999',
        'old_price' => '₹22,999',
        'duration' => '5 Nights 6 Days',
        'destinations' => '4 Destinations',
        'image' => 'Image-43-2-600x471.webp',
        'route' => 'Shimla - Manali - Solang Valley - Kullu',
        'map' => [['Shimla', 31.1048, 77.1734], ['Kullu', 31.9579, 77.1095], ['Manali', 32.2432, 77.1892], ['Solang Valley', 32.3150, 77.1570]],
        'about' => 'A romantic Himachal honeymoon package with scenic stays, private transfers, Shimla charm, Manali sightseeing and Solang Valley experiences.',
        'locations' => [['Shimla', 'Image-53-600x471.webp', '02 Days'], ['Manali', 'Image-50-1-600x471.webp', '03 Days'], ['Solang Valley', 'Image-52-2-600x471.webp', '01 Day']],
        'highlights' => ['Romantic Shimla and Manali stay.', 'Private sightseeing and transfers.', 'Solang Valley excursion.', 'Hotel, meals and pickup n drop.', 'Ideal for honeymoon couples.'],
        'itinerary' => [
            ['Day-01', 'Arrival in Shimla', 'Pickup and check in to Shimla hotel.', 'Car', 'Arrival, leisure', 'Dinner', 'Shimla Hotel'],
            ['Day-02', 'Shimla Kufri', 'Visit Kufri and Shimla local landmarks.', 'Car', 'Sightseeing', 'Breakfast, Dinner', 'Shimla Hotel'],
            ['Day-03', 'Shimla to Manali', 'Drive to Manali via Kullu valley.', 'Car', 'Valley drive', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-04', 'Manali Local', 'Visit Hadimba Temple, Vashisht and Mall Road.', 'Car', 'Local tour', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-05', 'Solang Valley', 'Adventure and mountain views at Solang Valley.', 'Car', 'Adventure', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-06', 'Departure', 'Checkout and drop.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'kinnaur-tour-package' => [
        'title' => 'Kinnaur Tour Package',
        'price' => '₹18,499',
        'old_price' => '₹23,499',
        'duration' => '5 Nights 6 Days',
        'destinations' => '5 Destinations',
        'image' => 'Image-45-600x471.webp',
        'route' => 'Shimla - Sarahan - Sangla - Chitkul - Kalpa - Shimla',
        'map' => [['Shimla', 31.1048, 77.1734], ['Sarahan', 31.5091, 77.7938], ['Sangla', 31.4227, 78.2624], ['Chitkul', 31.3507, 78.4367], ['Kalpa', 31.5374, 78.2513], ['Shimla', 31.1048, 77.1734]],
        'about' => 'An offbeat Himachal journey through Kinnaur, covering Sarahan, Sangla, Chitkul and Kalpa with dramatic valleys and peaceful mountain stays.',
        'locations' => [['Sangla', 'Image-43-2-600x471.webp', '02 Days'], ['Chitkul', 'Image-45-600x471.webp', '01 Day'], ['Kalpa', 'Image-56-1-600x471.webp', '02 Days']],
        'highlights' => ['Sarahan temple and mountain views.', 'Sangla valley stay.', 'Chitkul last village excursion.', 'Kalpa and Kinner Kailash views.', 'Offbeat Himachal experience.'],
        'itinerary' => [
            ['Day-01', 'Shimla to Sarahan', 'Drive from Shimla to Sarahan.', 'Car', 'Transfer, temple visit', 'Dinner', 'Sarahan Hotel'],
            ['Day-02', 'Sarahan to Sangla', 'Scenic drive to Sangla valley.', 'Car', 'Valley drive', 'Breakfast, Dinner', 'Sangla Hotel'],
            ['Day-03', 'Chitkul Excursion', 'Visit Chitkul village and return to Sangla.', 'Car', 'Village tour', 'Breakfast, Dinner', 'Sangla Hotel'],
            ['Day-04', 'Sangla to Kalpa', 'Drive to Kalpa and enjoy Kinner Kailash views.', 'Car', 'Transfer, sightseeing', 'Breakfast, Dinner', 'Kalpa Hotel'],
            ['Day-05', 'Kalpa Local', 'Explore Kalpa and nearby areas.', 'Car', 'Local sightseeing', 'Breakfast, Dinner', 'Kalpa Hotel'],
            ['Day-06', 'Return to Shimla', 'Checkout and drive back to Shimla.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
    'spiti-family-tour-package' => [
        'title' => 'Spiti Family Tour Package',
        'price' => '₹28,999',
        'old_price' => '₹35,999',
        'duration' => '7 Nights 8 Days',
        'destinations' => '6 Destinations',
        'image' => 'Image-56-1-600x471.webp',
        'route' => 'Shimla - Kalpa - Kaza - Tabo - Chandratal - Manali',
        'map' => [['Shimla', 31.1048, 77.1734], ['Kalpa', 31.5374, 78.2513], ['Kaza', 32.2253, 78.0716], ['Tabo', 32.0939, 78.3836], ['Chandratal', 32.4753, 77.6150], ['Manali', 32.2432, 77.1892]],
        'about' => 'A family-friendly Spiti route with planned halts, homestays or hotels, monasteries, valleys and high-altitude landscapes at a comfortable pace.',
        'locations' => [['Kalpa', 'Image-43-2-600x471.webp', '02 Days'], ['Kaza', 'Image-45-600x471.webp', '03 Days'], ['Chandratal', 'Image-56-1-600x471.webp', '01 Day']],
        'highlights' => ['Comfort-paced Spiti family itinerary.', 'Kalpa and Kaza stays.', 'Tabo monastery and local villages.', 'Chandratal lake visit as per season.', 'Hotels, meals and transfers.'],
        'itinerary' => [
            ['Day-01', 'Shimla to Kalpa', 'Drive to Kalpa with scenic stops.', 'Car', 'Transfer', 'Dinner', 'Kalpa Hotel'],
            ['Day-02', 'Kalpa Local', 'Explore Kalpa and enjoy mountain views.', 'Car', 'Local tour', 'Breakfast, Dinner', 'Kalpa Hotel'],
            ['Day-03', 'Kalpa to Kaza', 'Drive into Spiti valley.', 'Car', 'Road trip', 'Breakfast, Dinner', 'Kaza Stay'],
            ['Day-04', 'Kaza Local', 'Visit monasteries and nearby villages.', 'Car', 'Monastery tour', 'Breakfast, Dinner', 'Kaza Stay'],
            ['Day-05', 'Tabo Excursion', 'Visit Tabo and return to Kaza.', 'Car', 'Village, monastery', 'Breakfast, Dinner', 'Kaza Stay'],
            ['Day-06', 'Kaza to Chandratal', 'Drive to Chandratal as per route and season.', 'Car', 'Lake visit', 'Breakfast, Dinner', 'Camp/Stay'],
            ['Day-07', 'Chandratal to Manali', 'Drive to Manali through high passes.', 'Car', 'Transfer', 'Breakfast, Dinner', 'Manali Hotel'],
            ['Day-08', 'Departure', 'Checkout and drop.', 'Car', 'Departure', 'Breakfast', 'Departure'],
        ],
    ],
];

$slug = $_GET['tour'] ?? 'shimla-manali-tour-package';

// Resolve public package URLs that use a different slug from the stored package data.
if ($slug === 'himachal-honeymoon-package') {
    $tour = $tourDetails['himachal-pradesh-honeymoon-packages'];
    $tour['title'] = 'Himachal Honeymoon Package';
} elseif ($slug === 'spiti-valley-tour-package') {
    $tour = $tourDetails['spiti-group-tour-package'];
    $tour['title'] = 'Spiti Valley Tour Package';
} else {
    $tour = $tourDetails[$slug] ?? $tourDetails['shimla-manali-tour-package'];
}
$pageTitle = $tour['title'] . ' | Himachal Stay';
require __DIR__ . '/includes/header.php';
?>

<section class="tour-hero" style="background-image:linear-gradient(rgba(0,0,0,.42),rgba(0,0,0,.42)),url('<?php echo hs_tour_image_url($slug); ?>')">
    <div class="container">
        <p>Starting From <strong><?php echo $tour['price']; ?></strong> /per person</p>
        <h1><?php echo $tour['title']; ?></h1>
        <span><?php echo $tour['duration']; ?> | <?php echo $tour['destinations']; ?></span>
    </div>
</section>

<section class="tour-trust-strip">
    <span><i class="fa-solid fa-check"></i> No Booking Fee</span>
    <span><i class="fa-solid fa-check"></i> Best Price Ever</span>
    <span class="review-dots"><b></b><b></b><b></b><b></b><b></b> (4.5/5) based on 138 reviews</span>
    <span><i class="fa-solid fa-seedling"></i> 100% Himachal Local Support</span>
</section>

<section class="tour-detail-wrap">
    <div class="container">
        <div class="tour-layout">
            <div class="tour-main">
                <section class="tour-block">
                    <h2>About Tour Package</h2>
                    <p><?php echo $tour['about']; ?></p>
                    <div class="tour-info-grid">
                        <?php
                        $info = [
                            ['fa-hotel', 'Accomodation', 'Deluxe Hotel'],
                            ['fa-utensils', 'Meals', 'Breakfast & Dinner'],
                            ['fa-train-subway', 'Transportation', 'Taxi, Car'],
                            ['fa-users', 'Group Size', '2-12'],
                            ['fa-language', 'Language', 'Hindi, English'],
                            ['fa-paw', 'Animal', 'No Pets'],
                            ['fa-calendar-days', 'Age Range', 'All Age'],
                            ['fa-leaf', 'Season', 'All Season'],
                            ['fa-list', 'Category', 'Himachal Tour'],
                        ];
                        foreach ($info as $item): ?>
                            <div><i class="fa-solid <?php echo $item[0]; ?>"></i><span><?php echo $item[1]; ?></span><strong><?php echo $item[2]; ?></strong></div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="tour-block">
                    <h2>Explore Locations</h2>
                    <div class="tour-location-grid">
                        <?php foreach ($tour['locations'] as $location): ?>
                            <article><img src="<?php echo hs_tour_image_url($location[0]); ?>" alt="<?php echo $location[0]; ?>"><h3><?php echo $location[0]; ?></h3><p>(<?php echo $location[2]; ?>)</p></article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="tour-block">
                    <h2>Highlights of the Tour</h2>
                    <ul class="tour-check-list">
                        <?php foreach ($tour['highlights'] as $highlight): ?><li><?php echo $highlight; ?></li><?php endforeach; ?>
                    </ul>
                </section>

                <section class="tour-block">
                    <div class="tour-title-row"><h2>Tour Itinerary</h2><button type="button" data-expand-itinerary>Expand All +</button></div>
                    <div class="route-title"><i class="fa-solid fa-location-arrow"></i><strong><?php echo explode(' - ', $tour['route'])[0]; ?></strong><span>( Departure: 8:00 am - 8:30am )</span></div>
                    <div class="tour-itinerary">
                        <?php foreach ($tour['itinerary'] as $index => $day): ?>
                            <details <?php echo $index === 0 ? 'open' : ''; ?>>
                                <summary><span><i class="fa-solid fa-location-dot"></i><?php echo $day[0]; ?></span><?php echo $day[1]; ?><i class="fa-solid fa-caret-up"></i></summary>
                                <p><?php echo $day[2]; ?></p>
                                <dl>
                                    <dt><i class="fa-solid fa-diamond-turn-right"></i> Transport</dt><dd><?php echo $day[3]; ?></dd>
                                    <dt><i class="fa-solid fa-wave-square"></i> Activities</dt><dd><?php echo $day[4]; ?></dd>
                                    <dt><i class="fa-solid fa-bowl-food"></i> Meals</dt><dd><?php echo $day[5]; ?></dd>
                                    <dt><i class="fa-solid fa-hotel"></i> Accomodation</dt><dd><?php echo $day[6]; ?> <a href="#">View Hotel</a></dd>
                                </dl>
                            </details>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="tour-block">
                    <h2>Package Destination Map</h2>
                    <div class="tour-map">
                        <div class="tour-route-map" data-route='<?php echo htmlspecialchars(json_encode($tour['map']), ENT_QUOTES, 'UTF-8'); ?>'></div>
                    </div>
                </section>

                <section class="tour-block">
                    <h2>Package Features List</h2>
                    <div class="feature-columns">
                        <div><h3>Include Features</h3><ul class="include"><li>Accommodation in hotel, homestay, resort or camp as per package.</li><li>Meals included as mentioned in the tour plan.</li><li>Local sightseeing and Himachal route guidance.</li><li>Pickup, drop and local taxi transfers as per itinerary.</li><li>Travel support for hotels, routes and day-wise planning.</li></ul></div>
                        <div><h3>Exclude Features</h3><ul class="exclude"><li>Personal expenses, shopping, tips and laundry.</li><li>Entry tickets, permits or activity charges if not mentioned.</li><li>Optional adventure activities and snow activity costs.</li><li>Meals not mentioned in the itinerary.</li><li>Extra taxi cost due to weather, road closure or route changes.</li></ul></div>
                    </div>
                </section>

                <section class="tour-brochure"><div><h2>Download Tour<br><em>Brochure!</em></h2></div><a href="#">Download <i class="fa-solid fa-arrow-up"></i></a></section>

                <section class="tour-block">
                    <h2>Additional Info</h2>
                    <ul class="tour-check-list simple"><li>Free cancellation may be available up to 24-48 hours before departure.</li><li>Health and safety guidelines depend on weather, road conditions and local rules.</li></ul>
                </section>

                <section class="tour-block">
                    <h2>Frequently Asked & Question</h2>
                    <div class="tour-faq">
                        <details><summary>What are the must-visit places in Himachal?</summary><p>Top places include Shimla, Manali, Kufri, Solang Valley, Dharamshala, Dalhousie, Khajjiar, Kinnaur and Spiti Valley.</p></details>
                        <details><summary>Do tour packages include entrance fees?</summary><p>Most sightseeing and transfers are included, while special permits or optional activity fees may be extra.</p></details>
                        <details><summary>What type of accommodation is included?</summary><p>Standard and deluxe hotel options are available, depending on package category and availability.</p></details>
                        <details><summary>Will I get a full refund if I cancel my trip?</summary><p>Refunds follow the cancellation policy and depend on the booking date, hotel terms and travel season.</p></details>
                    </div>
                </section>

                <section class="tour-block">
                    <h2>Customer Review & Rating</h2>
                    <div class="rating-box"><div><strong>Good</strong><span>★ ★ ★ ★ ★</span><p>0 based on 0 reviews</p><button>Write a Review</button></div><div><p>Overall 0.0</p><b></b><p>Transport 0.0</p><b></b><p>Food 0.0</p><b></b><p>Hospitality 0.0</p><b></b><p>Destination 0.0</p><b></b></div></div>
                    <p class="no-review">No reviews yet. Be the first to write one!</p>
                </section>
            </div>

            <aside class="tour-sidebar">
                <div class="booking-box">
                    <span class="discount">10% Off</span>
                    <p>Starting From</p>
                    <h3><?php if ($tour['old_price']) echo '<del>' . $tour['old_price'] . '</del>'; ?><?php echo $tour['price']; ?> <small>/per person</small></h3>
                    <ul><li>Money Back Guarantee.</li><li>Your Safety is Our Top Priority.</li></ul>
                    <a href="contact.php">Check Availability <i class="fa-solid fa-arrow-up"></i></a>
                    <a class="outline" href="contact.php">Submit an Enquiry <i class="fa-solid fa-arrow-up"></i></a>
                    <small><i class="fa-regular fa-circle-info"></i> Bonus Activity Included - Limited Time!</small>
                </div>
                <div class="customize-box">
                    <span>Customize</span>
                    <h3>Travel Package!</h3>
                    <ul><li>Make Your Favourite Package</li><li>Enjoy Your Trip</li></ul>
                    <p>60+ Guide Await to Help You</p>
                    <a href="contact.php">Customize Package <i class="fa-solid fa-arrow-up"></i></a>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="section package-section">
    <div class="container">
        <div class="section-title"><h2>Relevant Package</h2><p>A curated list of the most popular Himachal travel packages.</p></div>
        <div class="package-grid exact">
            <?php foreach (array_slice($tourDetails, 0, 3) as $relatedSlug => $pkg): ?>
                <article class="exact-package">
                    <div class="exact-img"><img src="<?php echo hs_tour_image_url($relatedSlug); ?>" alt="<?php echo htmlspecialchars($pkg['title'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy"><span>Family Tour</span></div>
                    <div class="exact-body"><h3><?php echo $pkg['title']; ?></h3><p class="pkg-meta package-link-meta"><i class="fa-solid fa-location-dot"></i><a href="destination-details.php"><?php echo $pkg['route']; ?></a><b aria-hidden="true"></b><span><?php echo $pkg['duration']; ?></span></p><div class="book-row"><a href="tour-details.php?tour=<?php echo $relatedSlug; ?>">Book Now <i class="fa-solid fa-arrow-up"></i></a><div><small>per person</small><strong><?php echo $pkg['price']; ?></strong></div></div><div class="card-bottom"><span><i class="fa-regular fa-lightbulb"></i> Experience</span><span><i class="fa-solid fa-plus"></i> Inclusion</span></div></div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
