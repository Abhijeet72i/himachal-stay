<?php
require_once __DIR__ . '/config.php';

if (!function_exists('hs_tour_image_url')) {
    function hs_tour_image_url(string $place): string {
        $key = strtolower(trim($place));
        $key = preg_replace('/[^a-z0-9]+/', '-', $key);
        $images = [
            'shimla' => 'shimla_1.jpg', 'shimla-manali-tour-package' => 'shimla_1.jpg',
            'shimla-sightseeing' => 'shimla_1.jpg', 'shimla-local-sightseeing' => 'shimla_1.jpg',
            'shimla-tour-package' => 'shimla_1.jpg', 'shimla-short-break-packages' => 'shimla_1.jpg',
            'manali' => 'manali_1.jpg', 'manali-tour-package' => 'manali_1.jpg',
            'manali-sightseeing' => 'manali_1.jpg', 'manali-local-sightseeing' => 'manali_1.jpg',
            'manali-weekend-tour-packages' => 'manali_1.jpg',
            'kufri' => 'kufri_1.jpg', 'narkanda' => 'narkanda_1.jpg',
            'mashobra' => 'mashobra_1.jpg', 'chail' => 'chail_1.jpg',
            'solang-valley' => 'solang_valley_1.jpg', 'atal-tunnel' => 'atal_tunnel_1.jpg',
            'sissu' => 'sissu_1.jpg', 'rohtang-pass' => 'rohtang_pass_1.jpg',
            'kullu' => 'manali_1.jpg', 'kasol' => 'kasol_1.jpg', 'manikaran' => 'manikaran_1.jpg',
            'dharamshala' => 'dharamshala_1.jpg', 'dharamshala-tour-package' => 'dharamshala_1.jpg',
            'dharamshala-local-sightseeing' => 'dharamshala_1.jpg',
            'mcleod-ganj' => 'mcleodganj_1.jpg', 'mcleodganj' => 'mcleodganj_1.jpg',
            'bhagsu-waterfall' => 'bhagsu_waterfall_1.jpg',
            'cricket-stadium' => 'cricket_stadium_1.jpg', 'kangra' => 'dharamshala_1.jpg',
            'dalhousie' => 'dalhousie_1.jpg', 'khajjiar' => 'khajjiar_1.jpg',
            'kinnaur' => 'kinnaur_1.jpg', 'kinnaur-tour-package' => 'kinnaur_1.jpg',
            'sangla' => 'sangla_1.jpg', 'rakcham' => 'rakcham_1.jpg',
            'chitkul' => 'chitkul_1.jpg', 'chitkul-sightseeing' => 'chitkul_1.jpg',
            'kalpa' => 'kalpa_1.jpg', 'spiti' => 'spiti_1.jpg', 'spiti-valley' => 'spiti_1.jpg',
            'spiti-family-tour-package' => 'spiti_1.jpg', 'spiti-group-tour-package' => 'spiti_1.jpg',
            'kaza' => 'kaza_1.jpg', 'key-monastery' => 'key_monastery_1.jpg',
            'nako-lake' => 'nako_lake_1.jpg', 'tabo' => 'tabo_1.jpg',
            'chicham-bridge' => 'chicham_bridge_1.jpg', 'lahaul' => 'spiti_1.jpg',
            'chandratal' => 'spiti_1.jpg', 'amritsar' => 'dharamshala_1.jpg',
            'himachal-honeymoon-package' => 'shimla_3.jpg',
            'river-rafting-manali' => 'river_rafting.jpg', 'paragliding-bir' => 'paragliding_1.jpg',
            'trekking-camping-spiti' => 'trekking_1.jpg', 'skiing-kufri' => 'Skiing & Snowboarding.jpg',
            'atv-rides-manali' => 'atv_rides.jpg', 'taxi-sedan' => 'sedan.jpg',
            'taxi-ertiga' => 'ertiga.jpg', 'taxi-innova' => 'innova.jpg', 'taxi-tempo' => 'tempo_traveller.jpg',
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


$directory = [
    'Popular Packages' => [
        ['Shimla Manali Tour Package', 'tour-details.php?tour=shimla-manali-tour-package'],
        ['Manali Tour Package', 'tour-details.php?tour=manali-tour-package'],
        ['Complete Himachal Tour', 'tour-details.php?tour=complete-himachal-tour-packages'],
        ['Himachal Honeymoon Package', 'tour-details.php?tour=himachal-honeymoon-package'],
        ['Spiti Valley Tour Package', 'tour-details.php?tour=spiti-valley-tour-package'],
    ],
    'Weekend Trips' => [
        ['Shimla Local Sightseeing', 'tour-details.php?tour=shimla-local-sightseeing'],
        ['Manali Local Sightseeing', 'tour-details.php?tour=manali-local-sightseeing'],
        ['Dharamshala Local Sightseeing', 'tour-details.php?tour=dharamshala-local-sightseeing'],
        ['Chitkul Weekend Trip', 'tour-details.php?tour=chitkul-sightseeing'],
    ],
    'By Destination' => [
        ['Shimla Packages', 'tour-category.php?cat=shimla-packages'],
        ['Manali Packages', 'tour-category.php?cat=manali-packages'],
        ['Kinnaur Packages', 'tour-category.php?cat=kinnaur-packages'],
        ['Dharamshala Packages', 'tour-category.php?cat=dharamshala-packages'],
        ['Lahaul & Spiti Packages', 'tour-category.php?cat=lahaul-spiti-packages'],
    ],
    'Tour Type' => [
        ['Family Tour', 'tour-category.php?cat=family-tour'],
        ['Honeymoon Tour', 'tour-category.php?cat=honeymoon-tour'],
        ['Adventure Tour', 'tour-category.php?cat=adventure-tour'],
        ['Group Tour', 'tour-category.php?cat=group-tour'],
        ['Solo Tour', 'tour-category.php?cat=solo-tour'],
    ],
    'Adventure Experiences' => [
        ['River Rafting', 'tour-category.php?cat=river-rafting'],
        ['Paragliding', 'tour-category.php?cat=paragliding'],
        ['Trekking & Camping', 'tour-category.php?cat=trekking-camping'],
        ['Skiing & Snowboarding', 'tour-category.php?cat=skiing-snowboarding'],
        ['ATV Rides', 'tour-category.php?cat=atv-rides'],
    ],
    'Quick Links' => [
        ['All Tour Packages', 'tours.php'],
        ['Custom Himachal Itinerary', 'tour-category.php?cat=custom-himachal-itinerary'],
        ['Taxi Booking', 'tour-category.php?cat=taxi-booking'],
        ['Travel Guides', 'blog.php'],
        ['Contact Tour Expert', 'contact.php'],
    ],
];

$cards = [
    'shimla-manali-tour-package' => ['Shimla Manali Tour Package', 'Shimla, Manali', '5 Night 6 Days', '₹12,999', '', 'Hotel|Food|Pickup n Drop', 'shimla_1.jpg', 'Family Tour'],
    'manali-tour-package' => ['Manali Tour Package', 'Manali, Solang Valley', '3 Nights 4 Days', '₹8,999', '', 'Round the Clock Service', 'manali_1.jpg', 'Adventure Tour'],
    'complete-himachal-tour-packages' => ['Complete Himachal Tour Packages', 'Manali, Shimla', '8 Nights 9 Days', '₹19,999', '', 'Tour|Hotel|Food', 'manali_2.jpg', 'Group Tour'],
    'himachal-honeymoon-package' => ['Himachal Honeymoon Package', 'Shimla, Manali', '5 Nights 6 Days', '₹15,999', '', 'Couple Tour|Hotel', 'shimla_3.jpg', 'Honeymoon Tour'],
    'spiti-valley-tour-package' => ['Spiti Valley Tour Package', 'Kaza, Key Monastery', '6 Nights 7 Days', '₹22,999', '', 'Adventure Tour|Featured', 'spiti_1.jpg', 'Adventure Tour'],
    'shimla-sightseeing' => ['Shimla Sightseeing', 'Shimla, Kufri', '3 Days', '₹10,000', '', 'Solo Tour', 'shimla_1.jpg', 'Solo Tour'],
    'manali-sightseeing' => ['Manali Sightseeing', 'Manali, Solang Valley', '3 Days', '₹12,000', '', 'Family Tour', 'manali_1.jpg', 'Family Tour'],
    'dharamshala-local-sightseeing' => ['Dharamshala Local Sightseeing', 'McLeod Ganj, Bhagsu', '1 Day', '₹15,000', '', 'Local Tour', 'dharamshala_1.jpg', 'Family Tour'],
    'chitkul-sightseeing' => ['Chitkul Weekend Trip', 'Chitkul, Sangla', '3 Days', '₹18,000', '', 'Weekend Trip', 'chitkul_1.jpg', 'Group Tour'],
    'river-rafting-manali' => ['River Rafting in Manali', 'Manali, Kullu', '01/Hours', '₹1,200', '', 'Adventure Tour', 'river_rafting.jpg', 'Adventure Tour'],
    'paragliding-bir' => ['Paragliding Himachal Experience', 'Dharamshala, Bir', '03/Hours', '₹2,500', '', 'Adventure Tour|Featured', 'paragliding_1.jpg', 'Adventure Tour'],
    'trekking-camping-spiti' => ['Trekking & Camping Escape', 'Spiti, Kinnaur', '3 Days/2 Nights', '₹6,999', '', 'Camping|Featured', 'trekking_1.jpg', 'Adventure Tour'],
    'skiing-kufri' => ['Skiing & Snowboarding Trip', 'Shimla, Kufri', '01/Days', '₹2,999', '', 'Snow Tour', 'Skiing & Snowboarding.jpg', 'Adventure Tour'],
    'atv-rides-manali' => ['ATV Rides Adventure', 'Manali, Solang Valley', '02/Hours', '₹1,800', '', 'Adventure Tour', 'atv_rides.jpg', 'Adventure Tour'],
    'taxi-sedan' => ['Sedan Taxi Booking', 'Shimla, Manali', 'As per Route', '₹2,000', '', 'Taxi|Sedan', 'sedan.jpg', 'Taxi Service'],
    'taxi-ertiga' => ['Ertiga Taxi Booking', 'Himachal Routes', 'As per Route', '₹3,000', '', 'Taxi|Ertiga', 'ertiga.jpg', 'Taxi Service'],
    'taxi-innova' => ['Innova Taxi Booking', 'Himachal Routes', 'As per Route', '₹5,000', '', 'Taxi|Innova', 'innova.jpg', 'Taxi Service'],
    'taxi-tempo' => ['Tempo Traveller Booking', 'Group Himachal Trip', 'As per Route', '₹5,500', '', 'Taxi|Group', 'tempo_traveller.jpg', 'Taxi Service'],
];

$groups = [
    'popular-packages' => ['Popular Packages', 'Himachal Stay tour packages loved by families, couples and groups.', ['shimla-manali-tour-package', 'manali-tour-package', 'complete-himachal-tour-packages', 'himachal-honeymoon-package', 'spiti-valley-tour-package']],
    'weekend-trips' => ['Weekend Trips', 'Short Himachal escapes for quick sightseeing and easy mountain breaks.', ['shimla-sightseeing', 'manali-sightseeing', 'dharamshala-local-sightseeing', 'chitkul-sightseeing']],
    'shimla-packages' => ['Shimla Packages', 'Kufri, Narkanda, Mashobra and classic Shimla sightseeing packages.', ['shimla-manali-tour-package', 'shimla-sightseeing', 'skiing-kufri', 'himachal-honeymoon-package']],
    'manali-packages' => ['Manali Packages', 'Solang Valley, Kullu, Kasol, Manikaran and Manali adventure packages.', ['manali-tour-package', 'complete-himachal-tour-packages', 'manali-sightseeing', 'river-rafting-manali', 'atv-rides-manali']],
    'kinnaur-packages' => ['Kinnaur Packages', 'Scenic Chitkul, Kalpa and Sangla routes with local Himachal planning.', ['chitkul-sightseeing', 'trekking-camping-spiti', 'spiti-valley-tour-package']],
    'dharamshala-packages' => ['Dharamshala Packages', 'McLeod Ganj, Bhagsu Waterfall and peaceful Dharamshala itineraries.', ['dharamshala-local-sightseeing', 'paragliding-bir', 'himachal-honeymoon-package']],
    'lahaul-spiti-packages' => ['Lahaul & Spiti Packages', 'Kaza, Key Monastery, Chicham Bridge and high-altitude adventure journeys.', ['spiti-valley-tour-package', 'trekking-camping-spiti', 'chitkul-sightseeing']],
    'family-tour' => ['Family Tour', 'Comfortable Himachal trips with hotels, sightseeing, meals and transfers.', ['shimla-manali-tour-package', 'manali-sightseeing', 'dharamshala-local-sightseeing', 'complete-himachal-tour-packages']],
    'honeymoon-tour' => ['Honeymoon Tour', 'Romantic Himachal packages for couples across Shimla and Manali.', ['himachal-honeymoon-package', 'shimla-manali-tour-package', 'manali-tour-package']],
    'adventure-tour' => ['Adventure Tour', 'Rafting, paragliding, trekking, skiing and ATV experiences in Himachal.', ['spiti-valley-tour-package', 'river-rafting-manali', 'paragliding-bir', 'trekking-camping-spiti', 'skiing-kufri', 'atv-rides-manali']],
    'group-tour' => ['Group Tour', 'Group-friendly Himachal packages with Tempo Traveller and guided routes.', ['complete-himachal-tour-packages', 'chitkul-sightseeing', 'taxi-tempo', 'spiti-valley-tour-package']],
    'solo-tour' => ['Solo Tour', 'Easy Himachal sightseeing options for solo travelers and short escapes.', ['shimla-sightseeing', 'manali-sightseeing', 'trekking-camping-spiti']],
    'river-rafting' => ['River Rafting', 'River rafting packages around Kullu and Manali.', ['river-rafting-manali', 'manali-tour-package', 'complete-himachal-tour-packages']],
    'paragliding' => ['Paragliding', 'Flying experiences across Himachal valleys and mountain views.', ['paragliding-bir', 'dharamshala-local-sightseeing', 'manali-tour-package']],
    'trekking-camping' => ['Trekking & Camping', 'Camping and trekking routes across Spiti, Kinnaur and Manali.', ['trekking-camping-spiti', 'spiti-valley-tour-package', 'chitkul-sightseeing']],
    'skiing-snowboarding' => ['Skiing & Snowboarding', 'Snow adventure packages around Kufri, Shimla and Manali.', ['skiing-kufri', 'shimla-sightseeing', 'manali-sightseeing']],
    'atv-rides' => ['ATV Rides', 'ATV ride options in Solang Valley and mountain adventure zones.', ['atv-rides-manali', 'manali-tour-package', 'complete-himachal-tour-packages']],
    'custom-himachal-itinerary' => ['Custom Himachal Itinerary', 'Tell us your dates, budget and travel style. We will build a custom Himachal plan.', ['shimla-manali-tour-package', 'complete-himachal-tour-packages', 'spiti-valley-tour-package', 'taxi-innova']],
    'taxi-booking' => ['Taxi Booking', 'Book Sedan, Ertiga, Innova and Tempo Traveller for Himachal routes.', ['taxi-sedan', 'taxi-ertiga', 'taxi-innova', 'taxi-tempo']],
    'taxi-sedan' => ['Sedan Taxi Booking', 'Comfortable Sedan taxis for Shimla, Manali and short Himachal transfers.', ['taxi-sedan', 'shimla-sightseeing', 'manali-sightseeing']],
    'taxi-ertiga' => ['Ertiga Taxi Booking', 'Ertiga taxi options for small families and flexible Himachal routes.', ['taxi-ertiga', 'shimla-manali-tour-package', 'manali-tour-package']],
    'taxi-innova' => ['Innova Taxi Booking', 'Spacious Innova rides for family trips, sightseeing and multi-day tours.', ['taxi-innova', 'complete-himachal-tour-packages', 'spiti-valley-tour-package']],
    'taxi-tempo' => ['Tempo Traveller Booking', 'Tempo Traveller options for group Himachal tours and weekend trips.', ['taxi-tempo', 'complete-himachal-tour-packages', 'chitkul-sightseeing']],
    'all-tour-packages' => ['All Tour Packages', 'Explore all Himachal Stay packages, weekend trips, adventure experiences and taxis.', array_keys($cards)],
];

$cat = $_GET['cat'] ?? 'all-tour-packages';
$current = $groups[$cat] ?? $groups['all-tour-packages'];
$pageTitle = $current[0] . ' | Himachal Stay';
$detailSlugs = [
    'shimla-manali-tour-package',
    'manali-tour-package',
    'complete-himachal-tour-packages',
    'himachal-honeymoon-package',
    'spiti-valley-tour-package',
    'shimla-sightseeing',
    'manali-sightseeing',
    'dharamshala-local-sightseeing',
    'chitkul-sightseeing',
];
require __DIR__ . '/includes/header.php';
?>

<section class="inner-hero tour-list-hero">
    <div class="container">
        <h1><?php echo $current[0]; ?></h1>
        <p><a href="index.php">Home</a> <span>•</span> <a href="tours.php">Tours</a> <span>•</span> <?php echo $current[0]; ?></p>
    </div>
</section>

<section class="tour-directory-section">
    <div class="container">
        <div class="tour-directory-menu">
            <?php foreach ($directory as $heading => $items): ?>
                <div>
                    <h3><?php echo $heading; ?></h3>
                    <?php foreach ($items as $item): ?>
                        <a href="<?php echo $item[1]; ?>"><span>•</span><?php echo $item[0]; ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="tour-list-section tour-category-list">
    <div class="container">
        <div class="tour-results">
            <div class="tour-results-toolbar">
                <p><strong><?php echo count($current[2]); ?></strong> Unforgettable Journey Await!</p>
                <div class="tour-sort">
                    <span>Sort By:</span>
                    <button type="button">Default <i class="fa-solid fa-caret-down"></i></button>
                    <button type="button" class="active" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
                    <button type="button" aria-label="List view"><i class="fa-solid fa-bars"></i></button>
                </div>
            </div>
            <div class="section-title tour-category-title">
                <h2><?php echo $current[0]; ?></h2>
                <p><?php echo $current[1]; ?></p>
            </div>

            <div class="tour-category-grid">
                <?php foreach ($current[2] as $slug): $pkg = $cards[$slug]; $cardHref = in_array($slug, $detailSlugs, true) ? 'tour-details.php?tour=' . $slug : 'contact.php'; ?>
                    <article class="exact-package tour-list-card">
                        <div class="exact-img">
                            <img src="<?php echo hs_tour_image_url($slug); ?>" alt="<?php echo htmlspecialchars($pkg[0], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php foreach (explode('|', $pkg[5]) as $badge): ?>
                                <span><?php echo $badge; ?></span>
                            <?php endforeach; ?>
                        </div>
                        <div class="exact-body">
                            <h3><a href="<?php echo $cardHref; ?>"><?php echo $pkg[0]; ?></a></h3>
                            <p class="pkg-meta package-link-meta"><i class="fa-solid fa-location-dot"></i><a href="destination.php?destination=<?php echo rawurlencode(strtolower(str_replace(" ", "-", explode(",", $pkg[1])[0]))); ?>"><?php echo $pkg[1]; ?></a><b aria-hidden="true"></b><span><?php echo $pkg[2]; ?></span></p>
                            <div class="book-row">
                                <a href="<?php echo $cardHref; ?>">Book Now <i class="fa-solid fa-arrow-up"></i></a>
                                <div>
                                    <small>price</small>
                                    <?php if ($pkg[4]): ?><del><?php echo $pkg[4]; ?></del><?php endif; ?>
                                    <strong><?php echo $pkg[3]; ?></strong>
                                </div>
                            </div>
                            <div class="card-bottom">
                                <span class="tip-trigger"><i class="fa-regular fa-lightbulb"></i> Experience <small>i</small><em>Including Himachal sightseeing, local guidance and memorable mountain experiences.</em></span>
                                <span class="tip-trigger"><i class="fa-solid fa-plus"></i> Inclusion <small>i</small><em>This option covers <strong>hotels, transfers, route planning</strong> and support as per package.</em></span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <nav class="blog-pagination tour-list-pagination" aria-label="Tour pagination">
                <a href="#"><i class="fa-solid fa-angle-left"></i> Prev</a>
                <a href="#" class="active">01</a>
                <a href="#">02</a>
                <a href="#">03</a>
                <a href="#">Next <i class="fa-solid fa-angle-right"></i></a>
            </nav>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
