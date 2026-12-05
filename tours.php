<?php
require_once __DIR__ . '/config.php';

if (!function_exists('hs_tour_image_url')) {
    function hs_tour_image_url(string $place): string {
        $key = strtolower(trim($place));
        $key = preg_replace('/[^a-z0-9]+/', '-', $key);

        $images = [
            'shimla' => 'shimla_1.jpg',
            'shimla-manali-tour-package' => 'shimla_1.jpg',
            'shimla-sightseeing' => 'shimla_1.jpg',
            'shimla-local-sightseeing' => 'shimla_1.jpg',
            'shimla-tour-package' => 'shimla_1.jpg',
            'shimla-short-break-packages' => 'shimla_1.jpg',
            'manali' => 'manali_1.jpg',
            'manali-tour-package' => 'manali_1.jpg',
            'manali-sightseeing' => 'manali_1.jpg',
            'manali-local-sightseeing' => 'manali_1.jpg',
            'manali-weekend-tour-packages' => 'manali_1.jpg',
            'kufri' => 'kufri_1.jpg',
            'narkanda' => 'narkanda_1.jpg',
            'mashobra' => 'mashobra_1.jpg',
            'chail' => 'chail_1.jpg',
            'solang-valley' => 'solang_valley_1.jpg',
            'atal-tunnel' => 'atal_tunnel_1.jpg',
            'sissu' => 'sissu_1.jpg',
            'rohtang-pass' => 'rohtang_pass_1.jpg',
            'kullu' => 'manali_1.jpg',
            'kasol' => 'kasol_1.jpg',
            'manikaran' => 'manikaran_1.jpg',
            'dharamshala' => 'dharamshala_1.jpg',
            'dharamshala-tour-package' => 'dharamshala_1.jpg',
            'dharamshala-local-sightseeing' => 'dharamshala_1.jpg',
            'mcleod-ganj' => 'mcleodganj_1.jpg',
            'mcleodganj' => 'mcleodganj_1.jpg',
            'bhagsu-waterfall' => 'bhagsu_waterfall_1.jpg',
            'cricket-stadium' => 'cricket_stadium_1.jpg',
            'kangra' => 'dharamshala_1.jpg',
            'dalhousie' => 'dalhousie_1.jpg',
            'khajjiar' => 'khajjiar_1.jpg',
            'kinnaur' => 'kinnaur_1.jpg',
            'kinnaur-tour-package' => 'kinnaur_1.jpg',
            'sangla' => 'sangla_1.jpg',
            'rakcham' => 'rakcham_1.jpg',
            'chitkul' => 'chitkul_1.jpg',
            'chitkul-sightseeing' => 'chitkul_1.jpg',
            'kalpa' => 'kalpa_1.jpg',
            'spiti' => 'spiti_1.jpg',
            'spiti-valley' => 'spiti_1.jpg',
            'spiti-valley-tour-package' => 'spiti_1.jpg',
            'spiti-family-tour-package' => 'spiti_1.jpg',
            'spiti-group-tour-package' => 'spiti_1.jpg',
            'kaza' => 'kaza_1.jpg',
            'key-monastery' => 'key_monastery_1.jpg',
            'nako-lake' => 'nako_lake_1.jpg',
            'tabo' => 'tabo_1.jpg',
            'chicham-bridge' => 'chicham_bridge_1.jpg',
            'lahaul' => 'spiti_1.jpg',
            'chandratal' => 'spiti_1.jpg',

            // Dedicated adventure photos — upload these exact filenames.
            'river-rafting-manali' => 'river_rafting_1.jpg',
            'atv-rides-manali' => 'atv_rides_1.jpg',
            'trekking-camping-spiti' => 'trekking_camping_1.jpg',
            'paragliding-bir' => 'paragliding_1.jpg',
            'skiing-kufri' => 'skiing_snowboarding_1.jpg',

            // Dedicated taxi fleet photos — upload these exact filenames.
            'taxi-sedan' => 'taxi_sedan_1.jpg',
            'taxi-ertiga' => 'taxi_ertiga_1.jpg',
            'taxi-innova' => 'taxi_innova_1.jpg',
            'taxi-tempo' => 'taxi_tempo_1.jpg',

            // Multi-destination tours use a random existing Himachal destination image.
            'complete-himachal-tour-packages' => '__random_himachal__',
            'grand-himachal-tour-with-amritsar' => '__random_himachal__',
            'mesmerising-himachal-tour-packages' => '__random_himachal__',
            'himachal-honeymoon-package' => 'manali_1.jpg',
            'dharamshala-mcleodganj-tour-packages' => 'dharamshala_1.jpg',
            'dharamshala-dalhousie-amritsar-tour-packages' => 'dharamshala_1.jpg',
        ];

        $filename = $images[$key] ?? 'shimla_1.jpg';
        if ($filename === '__random_himachal__') {
            $choices = ['manali_1.jpg', 'chitkul_1.jpg', 'shimla_1.jpg', 'spiti_1.jpg'];
            $filename = $choices[array_rand($choices)];
        }

        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$base = rtrim(dirname($scriptName), '/');
        return ($base === '' || $base === '.' ? '' : $base)
            . '/assets/destination-icons/' . rawurlencode($filename);
    }
}

$pageTitle = 'Tours | Himachal Stay';
require __DIR__ . '/includes/header.php';

$tourCards = [
    ['Shimla Manali Tour Package', 'Shimla, Manali', '5 Night 6 Days', '₹12,999', '', 'Hotel|Food|Pickup n Drop', 'beautiful-tourist-greece-with-meteora-monasteries-background-400x550.webp', 'shimla-manali-tour-package', 'Family Tour'],
    ['Manali Tour Package', 'Manali, Solang Valley', '3 Nights 4 Days', '₹8,999', '', 'Round the Clock Service', 'Image-50-1-600x471.webp', 'manali-tour-package', 'Adventure Tour'],
    ['Complete Himachal Tour Packages', 'Manali, Shimla', '8 Nights 9 Days', '₹19,999', '', 'Tour|Hotel|Food', 'Image-52-2-600x471.webp', 'complete-himachal-tour-packages', 'Group Tour'],
    ['Shimla Sightseeing', 'Shimla, Kufri', '3 Days', '₹10,000', '', 'Solo Tour', 'Image-54-600x471.webp', 'shimla-sightseeing', 'Solo Tour'],
    ['Manali Sightseeing', 'Manali, Sissu', '3 Days', '₹12,000', '', 'Adventure Tour|Featured', 'experience-14-650x400.webp', 'manali-sightseeing', 'Adventure Tour'],
    ['Dharamshala Tour Package', 'Dharamshala, Mcleod Ganj', '3 Days', '₹15,000', '', 'Group Tour', 'Image-56-600x471.webp', 'dharamshala-tour-package', 'Group Tour'],
    ['Shimla Local Sightseeing', 'Shimla', '01 Day', '₹2,000', '', 'Solo Tour', 'Image-53-600x471.webp', 'shimla-local-sightseeing', 'Solo Tour'],
    ['Manali Local Sightseeing', 'Manali', '01 Day', '₹2,000', '', 'Family Tour', 'Image-50-1-600x471.webp', 'manali-local-sightseeing', 'Family Tour'],
    ['Dharamshala Local Sightseeing', 'Dharamshala', '3 Days', '₹15,000', '', 'Group Tour|Featured', 'Image-58-600x471.webp', 'dharamshala-local-sightseeing', 'Group Tour'],
    ['Chitkul Sightseeing', 'Kinnaur, Chitkul', '3 Days', '₹18,000', '', 'Adventure Tour', 'Image-56-1-600x471.webp', 'chitkul-sightseeing', 'Adventure Tour'],
    ['Kinnaur Tour Package', 'Sangla, Kalpa', '5 Nights 6 Days', '₹18,499', '₹23,499', 'Sale on!|Adventure Tour', 'Image-45-600x471.webp', 'kinnaur-tour-package', 'Adventure Tour'],
    ['Spiti Family Tour Package', 'Spiti, Kaza', '7 Nights 8 Days', '₹28,999', '₹35,999', 'Family Tour|Featured', 'Image-43-2-600x471.webp', 'spiti-family-tour-package', 'Family Tour'],
];

$filters = [
    'Popular' => ['Shimla' => '06', 'Manali' => '06', 'Spiti' => '03', 'Kinnaur' => '04', 'Dharamshala' => '04'],
    'Shimla' => ['Kufri' => '03', 'Narkanda' => '02', 'Tattapani' => '01', 'Mashobra' => '02', 'Chail' => '02'],
    'Manali' => ['Rohtang Pass' => '02', 'Atal Tunnel' => '03', 'Solang Valley' => '04', 'Kasol' => '02', 'Sissu' => '02'],
    'Kinnaur' => ['Chitkul' => '02', 'Kalpa' => '02', 'Sangla' => '02', 'Rakcham' => '01'],
    'Dharamshala' => ['McLeod Ganj' => '02', 'Khajjiar' => '01', 'Dalhousie' => '02', 'Bhagsu Waterfall' => '01'],
    'Lahaul & Spiti' => ['Nako Lake' => '01', 'Tabo' => '01', 'Kaza' => '02', 'Key Monastery' => '01', 'Chicham Bridge' => '01'],
];

$experiences = [
    'River Rafting' => '04',
    'Paragliding' => '05',
    'Trekking & Camping' => '09',
    'Skiing & Snowboarding' => '03',
    'ATV Rides' => '06',
    'Motorcycling' => '05',
];
?>

<section class="inner-hero tour-list-hero">
    <div class="container">
        <h1>Tour</h1>
        <p><a href="index.php">Home</a> <span>•</span> Tours</p>
    </div>
</section>

<section class="tour-list-section">
    <div class="container">
        <div class="tour-list-layout">
            <aside class="tour-filter-panel">
                <div class="tour-filter-head">
                    <h2>Filter</h2>
                    <button type="button">Clear All</button>
                </div>

                <div class="tour-filter-group">
                    <h3>Destinations</h3>
                    <?php foreach ($filters as $group => $items): ?>
                        <details class="filter-accordion"<?php echo $group === 'Popular' ? ' open' : ''; ?>>
                            <summary><span><input type="checkbox" aria-label="<?php echo $group; ?>"> <?php echo $group; ?></span><i class="fa-solid fa-caret-down"></i></summary>
                            <ul>
                                <?php foreach ($items as $name => $count): ?>
                                    <li><label><input type="checkbox"> <?php echo $name; ?></label><span><?php echo $count; ?></span></li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endforeach; ?>
                </div>

                <div class="tour-filter-group">
                    <h3>Tour Type</h3>
                    <div class="filter-chip-row">
                        <button type="button">Adventure Tour</button>
                        <button type="button">Family Tour</button>
                        <button type="button">Group Tour</button>
                        <button type="button">Solo Tour</button>
                    </div>
                </div>

                <div class="tour-filter-group">
                    <h3>Pricing</h3>
                    <div class="price-range">
                        <span></span>
                    </div>
                    <div class="price-values"><strong>₹2,000</strong><strong>₹32,000</strong></div>
                </div>

                <div class="tour-filter-group">
                    <h3>Experiences</h3>
                    <ul class="filter-simple-list">
                        <?php foreach ($experiences as $name => $count): ?>
                            <li><label><input type="checkbox"> <?php echo $name; ?></label><span><?php echo $count; ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="destinations.php" class="filter-more">See More +</a>
                </div>

                <div class="tour-filter-group">
                    <h3>Discount & Offer</h3>
                    <ul class="filter-simple-list">
                        <li><label><input type="checkbox"> Last Minutes Deal</label><span>11</span></li>
                        <li><label><input type="checkbox"> Special Offer</label><span>12</span></li>
                    </ul>
                </div>
            </aside>

            <main class="tour-results">
                <div class="tour-results-toolbar">
                    <p><strong><?php echo count($tourCards); ?></strong> Unforgettable Journey Await!</p>
                    <div class="tour-sort">
                        <span>Sort By:</span>
                        <button type="button">Default <i class="fa-solid fa-caret-down"></i></button>
                        <button type="button" class="active" aria-label="Grid view"><i class="fa-solid fa-grip"></i></button>
                        <button type="button" aria-label="List view"><i class="fa-solid fa-bars"></i></button>
                    </div>
                </div>

                <div class="tour-list-grid">
                    <?php foreach ($tourCards as $pkg): ?>
                        <article class="exact-package tour-list-card">
                            <div class="exact-img">
                                <img src="<?php echo hs_tour_image_url($pkg[7]); ?>" alt="<?php echo htmlspecialchars($pkg[0], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php foreach (explode('|', $pkg[5]) as $badge): ?>
                                    <span><?php echo $badge; ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="exact-body">
                                <h3><a href="tour-details.php?tour=<?php echo $pkg[7]; ?>"><?php echo $pkg[0]; ?></a></h3>
                                <p class="pkg-meta package-link-meta">
                                    <i class="fa-solid fa-location-dot"></i>
                                    <a href="destination.php?destination=<?php echo rawurlencode(strtolower(str_replace(" ", "-", explode(",", $pkg[1])[0]))); ?>"><?php echo $pkg[1]; ?></a>
                                    <b aria-hidden="true"></b>
                                    <span><?php echo $pkg[2]; ?></span>
                                </p>
                                <div class="book-row">
                                    <a href="tour-details.php?tour=<?php echo $pkg[7]; ?>">Book Now <i class="fa-solid fa-arrow-up"></i></a>
                                    <div>
                                        <small>starting price</small>
                                        <strong><?php echo $pkg[4] ? '<del>' . $pkg[4] . '</del>' : ''; ?><?php echo $pkg[3]; ?></strong>
                                    </div>
                                </div>
                                <div class="card-bottom">
                                    <span class="tip-trigger"><i class="fa-regular fa-lightbulb"></i> Experience <small>i</small><em>Including activities <strong>local sightseeing, mountain viewpoints, scenic drives and flexible Himachal routes</strong> with this package.</em></span>
                                    <span class="tip-trigger"><i class="fa-solid fa-plus"></i> Inclusion <small>i</small><em>This package can include <strong>hotel support, taxi service, meals, pickup n drop and local assistance</strong> based on your plan.</em></span>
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
            </main>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
