<?php
require_once __DIR__ . '/config.php';

/**
 * Resolve destination images to the real local file and build a browser URL.
 * This avoids depending on a possibly outdated IMG_BASE path.
 */
if (!function_exists('hs_destination_image_url')) {
    /**
     * Resolve a destination image using the new folder convention.
     * Destination-page galleries and place cards prefer popular-destinations.
     * The navbar should use hs_destination_thumbnail_url() from header.php.
     */
    function hs_destination_image_url($imageName, $fallbackSlug = 'shimla')
    {
        static $urlBase = null;
        $imageName = basename(trim((string) $imageName));
        if ($imageName === '') {
            return '';
        }

        if ($urlBase === null) {
            $urlBase = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
            $urlBase = rtrim($urlBase, '/');
            if ($urlBase === '.' || $urlBase === '/') {
                $urlBase = '';
            }
        }

        // Hero and place images must come from this folder first.
        $popularPath = __DIR__ . '/assets/popular-destinations/' . $imageName;
        if (!is_file($popularPath) && strtolower($imageName) === 'shimla_1.jpg') {
            $shimlaLegacy = __DIR__ . '/assets/popular-destinations/shimla1.jpg';
            if (is_file($shimlaLegacy)) $popularPath = $shimlaLegacy;
        }
        if (is_file($popularPath)) {
            return $urlBase . '/assets/popular-destinations/' . rawurlencode($imageName);
        }

        // Allow existing non-destination assets (season/tour images) to continue working.
        $legacyRoots = [
            __DIR__ . '/assets/destination-images',
            __DIR__ . '/assets/destinations',
            __DIR__ . '/assets/images',
            __DIR__ . '/assets/img',
            __DIR__ . '/assets',
            __DIR__ . '/images',
            __DIR__ . '/img',
            __DIR__ . '/uploads',
            __DIR__ . '/media',
        ];
        foreach ($legacyRoots as $root) {
            if (!is_dir($root)) continue;
            try {
                $iterator = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::LEAVES_ONLY
                );
                foreach ($iterator as $file) {
                    if ($file->isFile() && strcasecmp($file->getFilename(), $imageName) === 0) {
                        $relative = str_replace('\\', '/', substr($file->getPathname(), strlen(__DIR__)));
                        return $urlBase . $relative;
                    }
                }
            } catch (Throwable $e) {
                // Keep trying the remaining media folders.
            }
        }

        // Last fallback: matching first image in the navbar thumbnail folder.
        $fallbackSlug = strtolower(trim((string) $fallbackSlug));
        $fallbackNames = [
            'mcleod-ganj' => 'mcleodganj',
            'solang-valley' => 'solang_valley',
            'rohtang-pass' => 'rohtang_pass',
            'cricket-stadium' => 'cricket_stadium',
            'key-monastery' => 'key_monastery',
            'bhagsu-waterfall' => 'bhagsu',
            'nako-lake' => 'nako',
            'chicham-bridge' => 'chicham',
            'koksar' => 'khoksar',
            'lahaul-spiti' => 'spiti',
            'lahaul-and-spiti' => 'spiti',
        ];
        $fallbackName = ($fallbackNames[$fallbackSlug] ?? str_replace('-', '_', $fallbackSlug)) . '_1.jpg';
        $fallbackPath = __DIR__ . '/assets/destination-icons/' . $fallbackName;
        if (is_file($fallbackPath)) {
            return $urlBase . '/assets/destination-icons/' . rawurlencode($fallbackName);
        }
        return '';
    }
}

if (!function_exists('hs_destination_thumbnail_url')) {
    /** Return the first destination image specifically from destination-icons. */
    function hs_destination_thumbnail_url($slug)
    {
        $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        $base = rtrim($base, '/');
        if ($base === '.' || $base === '/') $base = '';
        $slug = strtolower(trim((string) $slug));
        $names = [
            'mcleod-ganj' => 'mcleodganj',
            'solang-valley' => 'solang_valley',
            'rohtang-pass' => 'rohtang_pass',
            'cricket-stadium' => 'cricket_stadium',
            'key-monastery' => 'key_monastery',
            'bhagsu-waterfall' => 'bhagsu',
            'nako-lake' => 'nako',
            'chicham-bridge' => 'chicham',
            'koksar' => 'khoksar',
            'lahaul-spiti' => 'spiti',
            'lahaul-and-spiti' => 'spiti',
        ];
        $file = ($names[$slug] ?? str_replace('-', '_', $slug)) . '_1.jpg';
        $path = __DIR__ . '/assets/destination-icons/' . $file;
        return is_file($path) ? $base . '/assets/destination-icons/' . rawurlencode($file) : '';
    }
}

function hs_destination_slug($value)
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($value)), '-');
}

$destinationsData = [
    'shimla' => [
        'name' => 'Shimla',
        'chips' => ['Capital - Shimla', 'Currency - INR ₹', 'Language - Hindi, English'],
        'description' => 'Shimla blends colonial charm, pine forests, cozy cafes and easy mountain viewpoints into one of Himachal’s most loved escapes. From Mall Road strolls to snowy Kufri drives, it is perfect for families, couples and relaxed weekend plans.',
        'gallery' => ['shimla_1.jpg', 'shimla_2.jpg', 'shimla_3.jpg'],
        'places' => [
            ['Kufri', 'kufri_1.jpg'],
            ['Narkanda', 'narkanda_1.jpg'],
            ['Tattapani', 'tattapani_1.jpg'],
            ['Mashobra', 'mashobra_1.jpg'],
            ['Chail', 'chail_1.jpg'],
            ['Mall Road', 'shimla_1.jpg'],
        ],
        'video' => 'shimla_video.mp4',
        'tours' => ['shimla-manali-tour-package', 'shimla-local-sightseeing', 'complete-himachal-tour-packages'],
    ],
    'manali' => [
        'name' => 'Manali',
        'chips' => ['Base - Kullu Valley', 'Currency - INR ₹', 'Language - Hindi, English'],
        'description' => 'Manali is where snow peaks, river valleys, adventure activities and cafe trails come together. It is ideal for Solang Valley, Atal Tunnel, Kasol and Manikaran routes with stays, sightseeing and taxi support.',
        'gallery' => ['manali_1.jpg', 'manali_2.jpg', 'manali_3.jpg'],
        'places' => [
            ['Rohtang Pass', 'rohtang_pass_1.jpg'],
            ['Atal Tunnel', 'atal_tunnel_1.jpg'],
            ['Solang Valley', 'solang_valley_1.jpg'],
            ['Kasol', 'kasol_1.jpg'],
            ['Manikaran', 'manikaran_1.jpg'],
            ['Sissu', 'sissu_1.jpg'],
            ['Koksar', 'khoksar_1.jpg'],
        ],
        'video' => 'manali.mp4',
        'tours' => ['manali-tour-package', 'shimla-manali-tour-package', 'complete-himachal-tour-packages'],
    ],
    'kinnaur' => [
        'name' => 'Kinnaur',
        'chips' => ['Region - Kinnaur', 'Currency - INR ₹', 'Language - Hindi, English'],
        'description' => 'Kinnaur is made for slow scenic travel: apple valleys, wooden villages, cliff roads and high mountain views. Chitkul, Kalpa, Sangla and Rakcham bring together peaceful stays and unforgettable road journeys.',
        'gallery' => ['kinnaur_1.jpg', 'kinnaur_2.jpg', 'kinnaur_3.jpg'],
        'places' => [
            ['Chitkul', 'chitkul_1.jpg'],
            ['Kalpa', 'kalpa_1.jpg'],
            ['Sangla', 'sangla_1.jpg'],
            ['Rakcham', 'rakcham_1.jpg'],
            ['Baspa Valley', 'rakcham_1.jpg'],
            ['Apple Orchards', 'kinnaur_1.jpg'],
        ],
        'video' => 'kinnaur.jpg',
        'tours' => ['spiti-valley-tour-package', 'complete-himachal-tour-packages', 'chitkul-weekend-trip'],
    ],
    'dharamshala' => [
        'name' => 'Dharamshala',
        'chips' => ['Region - Kangra', 'Currency - INR ₹', 'Language - Hindi, English'],
        'description' => 'Dharamshala brings together monasteries, waterfalls, cricket views and peaceful hill stays. It is a balanced Himachal destination for culture, cafes, day trips and mountain sightseeing.',
        'gallery' => ['dharamshala_1.jpg', 'dharamshala_2.jpg', 'dharamshala_3.jpg'],
        'places' => [
            ['McLeod Ganj', 'mcleodganj_1.jpg'],
            ['Khajjiar', 'khajjiar_1.jpg'],
            ['Dalhousie', 'dalhousie_1.jpg'],
            ['Cricket Stadium', 'cricket_stadium_1.jpg'],
            ['Bhagsu Waterfall', 'bhagsu_1.jpg'],
            ['Namgyal Monastery', 'mcleodganj_2.jpg'],
        ],
        'video' => 'dharamshala.jpg',
        'tours' => ['dharamshala-local-sightseeing', 'complete-himachal-tour-packages', 'himachal-honeymoon-package'],
    ],
    'spiti' => [
        'name' => 'Lahaul & Spiti',
        'chips' => ['Region - High Himalaya', 'Currency - INR ₹', 'Language - Hindi, English'],
        'description' => 'Lahaul and Spiti is a raw Himalayan circuit of monasteries, moonland valleys, high bridges, remote villages and starry nights. It is best for road trips, camping, biking and slow mountain exploration.',
        'gallery' => ['spiti_1.jpg', 'spiti_2.jpg', 'spiti_3.jpg'],
        'places' => [
            ['Nako Lake', 'nako_1.jpg'],
            ['Tabo', 'tabo_1.jpg'],
            ['Kaza', 'kaza_1.jpg'],
            ['Key Monastery', 'key_monastery_1.jpg'],
            ['Langza', 'langza_1.jpg'],
            ['Hikkim', 'hikkim_1.jpg'],
            ['Chicham Bridge', 'chicham_1.jpg'],
        ],
        'video' => 'spiti.jpg',
        'tours' => ['spiti-valley-tour-package', 'complete-himachal-tour-packages', 'himachal-honeymoon-package'],
    ],
];

$aliases = [
    'lahaul-spiti' => 'spiti', 'shimla-manali' => 'shimla', 'spiti-kinnaur' => 'spiti', 'complete-himachal' => 'shimla',
    'kufri' => 'shimla', 'narkanda' => 'shimla', 'tattapani' => 'shimla', 'mashobra' => 'shimla', 'chail' => 'shimla',
    'rohtang-pass' => 'manali', 'atal-tunnel' => 'manali', 'solang-valley' => 'manali', 'kasol' => 'manali', 'manikaran' => 'manali', 'sissu' => 'manali', 'koksar' => 'manali',
    'chitkul' => 'kinnaur', 'kalpa' => 'kinnaur', 'sangla' => 'kinnaur', 'rakcham' => 'kinnaur',
    'mcleod-ganj' => 'dharamshala', 'khajjiar' => 'dharamshala', 'dalhousie' => 'dharamshala', 'cricket-stadium' => 'dharamshala', 'bhagsu-waterfall' => 'dharamshala',
    'nako-lake' => 'spiti', 'tabo' => 'spiti', 'kaza' => 'spiti', 'key-monastery' => 'spiti', 'langza' => 'spiti', 'hikkim' => 'spiti', 'chicham-bridge' => 'spiti',
];

$slug = isset($_GET['destination']) ? hs_destination_slug($_GET['destination']) : 'dharamshala';
$baseSlug = $aliases[$slug] ?? $slug;
$destination = $destinationsData[$baseSlug] ?? $destinationsData['dharamshala'];

if ($slug !== $baseSlug) {
    $destination['name'] = ucwords(str_replace('-', ' ', $slug));
    $destination['chips'][0] = 'Region - ' . $destinationsData[$baseSlug]['name'];
}

$seasonCards = [
    ['Spring (March-May)', 'Weather: 12-20°C / 53-68°F', 'Cherry blossoms, cafe culture.', 'Moderate crowds.', 'Ideal for outdoor walks & photo spots.', 'Image-60-600x471.webp', 'Perfect For: First-time travelers, couples, light packers'],
    ['Summer (June-August)', 'Weather: 20-30°C / 68-86°F', 'Long daylight hours.', 'Open-air cinema, festivals.', 'High tourist volume & prices.', 'Image-50-1-600x471.webp', 'Perfect For: Festival lovers, families, nightlife explorers'],
    ['Autumn (Sep to Nov)', 'Weather: 0-18°C / 50-64°F', 'Golden parks, wine season.', 'Fewer tourists, great photos.', 'Fashion Week buzz.', 'Image-56-1-600x471.webp', 'Photographers, solo travelers, wine lovers'],
    ['Winter (Dec to Feb)', 'Weather: 3-8°C / 37-46°F', 'Christmas markets, cozy cafes.', 'Fewer crowds, better deals.', 'Occasional snow = pure magic.', 'Image-52-2-600x471.webp', 'Budget travelers, romantics, festive moods'],
];

$tourCards = [
    'shimla-manali-tour-package' => ['Shimla Manali Tour Package', 'Shimla, Manali', '5 Nights/6 Days', '₹12,999', '', 'Hotel|Food|Pickup n Drop', 'manali-package.jpg'],
    'manali-tour-package' => ['Manali Tour Package', 'Manali', '3 Nights/4 Days', '₹8,999', '', 'Round the Clock Service', 'Image-50-1-600x471.webp'],
    'complete-himachal-tour-packages' => ['Complete Himachal Tour Packages', 'Shimla, Manali', '8 Nights/9 Days', '₹19,999', '', 'Tour|Hotel|Food', 'complete-himachal-package.jpg'],
    'spiti-valley-tour-package' => ['Spiti Valley Tour Package', 'Spiti, Kinnaur', '7 Nights/8 Days', '₹24,999', '', 'Adventure Tour|Featured', 'Image-63-600x471.webp'],
    'chitkul-weekend-trip' => ['Chitkul Weekend Trip', 'Kinnaur', '3 Days', '₹18,000', '', 'Solo Tour', 'Image-56-1-600x471.webp'],
    'dharamshala-local-sightseeing' => ['Dharamshala Local Sightseeing', 'Dharamshala', '3 Days', '₹15,000', '', 'Family Tour', 'Image-58-600x471.webp'],
    'himachal-honeymoon-package' => ['Himachal Honeymoon Package', 'Shimla, Manali', '6 Nights/7 Days', '₹21,999', '', 'Family Tour', 'Image-59-600x471.webp'],
    'shimla-local-sightseeing' => ['Shimla Local Sightseeing', 'Shimla', '3 Days', '₹10,000', '', 'Solo Tour', 'Image-53-600x471.webp'],
];

$pageTitle = $destination['name'];
$activePage = 'destinations';
require __DIR__ . '/includes/header.php';
?>

<main class="destination-detail-page">
    <section class="destination-detail-gallery">
        <button class="dest-gallery-arrow dest-gallery-prev" type="button" aria-label="Previous image"><i class="fa-solid fa-arrow-left"></i></button>
        <div class="destination-gallery-grid">
            <?php foreach ($destination['gallery'] as $image): ?>
                <img src="<?php echo htmlspecialchars(hs_destination_image_url($image, $baseSlug), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($destination['name'], ENT_QUOTES, 'UTF-8'); ?>" fetchpriority="high">
            <?php endforeach; ?>
        </div>
        <button class="dest-gallery-arrow dest-gallery-next" type="button" aria-label="Next image"><i class="fa-solid fa-arrow-right"></i></button>
    </section>

    <section class="destination-intro-section">
        <div class="container">
            <h1><?php echo htmlspecialchars($destination['name']); ?></h1>
            <div class="destination-detail-chips">
                <?php foreach ($destination['chips'] as $chip): ?>
                    <span><?php echo htmlspecialchars($chip); ?></span>
                <?php endforeach; ?>
            </div>
            <p><?php echo htmlspecialchars($destination['description']); ?></p>
            <a class="destination-visit-link" href="#best-time">Best Time to Visit <i class="fa-solid fa-arrow-up"></i></a>
        </div>
    </section>

    <section class="destination-tourist-section">
        <div class="container-fluid px-lg-5">
            <h2>Popular Tourist Place</h2>
            <div class="tourist-slider-wrap">
                <button class="tourist-arrow tourist-prev" type="button" aria-label="Previous place"><i class="fa-solid fa-chevron-left"></i></button>
                <div class="tourist-place-row">
                    <?php foreach ($destination['places'] as $place): ?>
                        <a class="tourist-place-card" href="destination.php?destination=<?php echo hs_destination_slug($place[0]); ?>">
                            <img src="<?php echo htmlspecialchars(hs_destination_image_url($place[1], $baseSlug), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($place[0], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            <h3><?php echo htmlspecialchars($place[0]); ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
                <button class="tourist-arrow tourist-next" type="button" aria-label="Next place"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <section class="destination-why-section">
        <div class="container">
            <div class="section-head">
                <h2>Why Choose Only Us?</h2>
                <p>Because we do not just plan your trip — we craft unforgettable Himachal experiences.</p>
            </div>
            <div class="destination-why-grid">
                <article><i class="fa-solid fa-map-location-dot"></i><h3>Local Expertise</h3><p>Routes, stays and stops are planned with practical Himachal knowledge.</p></article>
                <article><i class="fa-solid fa-tags"></i><h3>Transparent Pricing</h3><p>Clear package and taxi estimates keep the journey easy to plan.</p></article>
                <article><i class="fa-solid fa-headset"></i><h3>24/7 Support</h3><p>We help with stays, cabs, sightseeing and changes during the trip.</p></article>
            </div>
            <div class="destination-why-pills">
                <span><i class="fa-solid fa-circle-check"></i> Personalized Itineraries</span>
                <span><i class="fa-solid fa-circle-check"></i> Trusted Guides & Partners</span>
                <span><i class="fa-solid fa-circle-check"></i> Curated Experiences</span>
            </div>
        </div>
    </section>

    <section class="destination-experience-section">
        <div class="destination-experience-heading">
            <h2>Recent Customer Experience</h2>
            <p>Sample guest feedback for the page layout. Please replace these examples with verified customer reviews before publishing.</p>
        </div>
        <div class="destination-review-grid">
            <?php
            $sampleReviews = $baseSlug === 'manali' ? [
                ['Vikram Thakur', 'Chandigarh', 'Our Manali trip was planned really well. The Solang Valley visit and hotel arrangements made the holiday comfortable for our family.', 'VT'],
                ['Ananya Rao', 'Delhi', 'The drive through Atal Tunnel and our stop at Sissu were beautiful. The itinerary gave us enough time to enjoy each place.', 'AR'],
                ['Saurabh Bansal', 'Jaipur', 'The team helped us organise sightseeing around Manali and nearby valleys. Everything was clear before we started the trip.', 'SB'],
                ['Meera Iyer', 'Bengaluru', 'We enjoyed the mountain views, local cafes and the relaxed pace of the trip. The travel support was helpful throughout.', 'MI'],
                ['Arjun Singh', 'Ludhiana', 'A lovely getaway with friends. Kasol and Manikaran were memorable stops, and the overall journey felt smooth.', 'AS'],
            ] : [
                ['Aditi Sharma', 'Delhi', 'The team helped us plan a relaxed Shimla trip. The hotel location and sightseeing route were convenient for our family.', 'AS'],
                ['Rohan Mehta', 'Chandigarh', 'Our Kufri and Mall Road visit was well organised. The driver was punctual and the trip felt smooth.', 'RM'],
                ['Priya Verma', 'Jaipur', 'Loved the mountain views and the thoughtful itinerary. We had enough time to explore without rushing.', 'PV'],
                ['Karan Malhotra', 'Ludhiana', 'Booking support was responsive and the trip details were clear. A lovely weekend in the hills.', 'KM'],
                ['Neha Kapoor', 'New Delhi', 'A comfortable experience for our group. Mashobra and the local viewpoints were highlights of our stay.', 'NK'],
            ];
            foreach ($sampleReviews as $review): ?>
                <article class="destination-review-card">
                    <div class="destination-review-stars" aria-label="Sample five-star review">★★★★★</div>
                    <p class="destination-review-quote">“<?php echo htmlspecialchars($review[2], ENT_QUOTES, 'UTF-8'); ?>”</p>
                    <div class="destination-review-author">
                        <span class="destination-review-avatar"><?php echo htmlspecialchars($review[3], ENT_QUOTES, 'UTF-8'); ?></span>
                        <div><strong><?php echo htmlspecialchars($review[0], ENT_QUOTES, 'UTF-8'); ?></strong><small><?php echo htmlspecialchars($review[1], ENT_QUOTES, 'UTF-8'); ?> · Sample review</small></div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="destination-best-time" id="best-time">
        <div class="container-fluid px-lg-5">
            <h2>Best Time to Visit</h2>
            <div class="season-grid">
                <?php foreach ($seasonCards as $season): ?>
                    <article class="season-card">
                        <img src="<?php echo htmlspecialchars(hs_destination_image_url($season[5], $baseSlug), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($season[0], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                        <div>
                            <h3><?php echo htmlspecialchars($season[0]); ?></h3>
                            <p><?php echo htmlspecialchars($season[1]); ?></p>
                            <h4>Highlights:</h4>
                            <ul>
                                <?php for ($i = 2; $i <= 4; $i++): ?>
                                    <li><span class="season-check"><i class="fa-solid fa-check"></i></span><span><?php echo htmlspecialchars($season[$i]); ?></span></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                        <span><?php echo htmlspecialchars($season[6]); ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="destination-video-section">
        <div class="container-fluid px-lg-5">
            <div class="destination-video-heading">
                <h2>Experience <?php echo htmlspecialchars($destination['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
                <p>Take a closer look at the beautiful valleys, mountain roads and scenic views of <?php echo htmlspecialchars($destination['name'], ENT_QUOTES, 'UTF-8'); ?>.</p>
            </div>
            <div class="destination-video-card">
                <video controls preload="metadata" playsinline poster="<?php echo htmlspecialchars(hs_destination_image_url($destination['gallery'][0], $baseSlug), ENT_QUOTES, 'UTF-8'); ?>">
                    <source src="assets/destination-icons/<?php echo rawurlencode($destination['video']); ?>" type="video/mp4">
                    Your browser does not support HTML5 video.
                </video>
            </div>
        </div>
    </section>

    <section class="destination-faq-section">
        <div class="container">
            <div class="section-head">
                <h2>Questions & Answer</h2>
                <p>We are committed to offering more than just bookings — we provide exceptional experiences.</p>
            </div>
            <div class="general-faq-list">
                <details open><summary>What services does Himachal Stay provide?</summary><p>We provide Himachal stays, tour packages, taxi services, sightseeing plans and customized itineraries.</p></details>
                <details><summary>Do you offer customized Himachal travel packages?</summary><p>Yes. We can customize routes, stays, taxis and activities based on your budget and travel dates.</p></details>
                <details><summary>Can I book hotels, taxis and tours separately?</summary><p>Yes. You can book a complete package or choose only hotels, taxi service or sightseeing support.</p></details>
                <details><summary>What payment methods do you accept?</summary><p>We accept UPI, bank transfer, Google Pay and PhonePe.</p></details>
            </div>
        </div>
    </section>

    <section class="destination-tours-section">
        <div class="container-fluid px-lg-5">
            <div class="section-head">
                <h2>3 Tours Available in <?php echo htmlspecialchars($destination['name']); ?></h2>
                <p>A curated list of the most popular Himachal travel packages based on different destinations.</p>
            </div>
            <div class="destination-tours-grid">
                <?php foreach ($destination['tours'] as $tourSlug):
                    $tour = $tourCards[$tourSlug] ?? reset($tourCards);
                    $tourUrl = 'tour-details.php?tour=' . rawurlencode($tourSlug);
                ?>
                    <article class="exact-package">
                        <div class="exact-img">
                            <a class="tour-card-media-link" href="<?php echo $tourUrl; ?>" aria-label="<?php echo htmlspecialchars($tour[0]); ?>">
                                <img src="<?php echo htmlspecialchars(hs_destination_image_url($tour[6], $baseSlug), ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($tour[0], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                            </a>
                            <?php foreach (explode('|', $tour[5]) as $badge): ?><span><?php echo htmlspecialchars($badge); ?></span><?php endforeach; ?>
                        </div>
                        <div class="exact-body">
                            <h3><a class="tour-card-title-link" href="<?php echo $tourUrl; ?>"><?php echo htmlspecialchars($tour[0]); ?></a></h3>
                            <p class="pkg-meta package-link-meta"><i class="fa-solid fa-location-dot"></i><a href="destination.php?destination=<?php echo hs_destination_slug($tour[1]); ?>"><?php echo htmlspecialchars($tour[1]); ?></a><b aria-hidden="true"></b><span><?php echo htmlspecialchars($tour[2]); ?></span></p>
                            <div class="book-row"><a href="<?php echo $tourUrl; ?>">Book Now <i class="fa-solid fa-arrow-up"></i></a><div><small>per person</small><strong><?php echo htmlspecialchars($tour[3]); ?></strong></div></div>
                            <div class="card-bottom"><span class="tip-trigger"><i class="fa-regular fa-lightbulb"></i> Experience <small>i</small><em>Including activities <strong>Local sightseeing, scenic routes and Himachal experiences</strong> with this package.</em></span><span class="tip-trigger"><i class="fa-solid fa-plus"></i> Inclusion <small>i</small><em>This package covers <strong>stays, daily meals, transfers and local assistance</strong>.</em></span></div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<script>
(function () {
    const row = document.querySelector('.destination-detail-page .tourist-place-row');
    const wrap = document.querySelector('.destination-detail-page .tourist-slider-wrap');
    if (!row || !wrap || row.dataset.autoSliderReady === 'true') return;
    row.dataset.autoSliderReady = 'true';

    const originals = Array.from(row.children);
    if (originals.length < 2) return;

    // Duplicate the first cards so the carousel can loop without a visible pause.
    originals.forEach((card) => {
        const clone = card.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.tabIndex = -1;
        clone.querySelectorAll('a, button, input, select, textarea').forEach((el) => { el.tabIndex = -1; });
        row.appendChild(clone);
    });

    let timer = null;
    let paused = false;
    const interval = 3200;

    function stepSize() {
        const card = row.querySelector('.tourist-place-card');
        if (!card) return 0;
        const style = getComputedStyle(row);
        const gap = parseFloat(style.columnGap || style.gap) || 0;
        return card.getBoundingClientRect().width + gap;
    }

    function advance(direction) {
        const step = stepSize();
        if (!step) return;
        const originalWidth = step * originals.length;
        if (direction > 0 && row.scrollLeft >= originalWidth - step * 0.25) row.scrollLeft = 0;
        if (direction < 0 && row.scrollLeft <= 0) row.scrollLeft = originalWidth;
        row.scrollBy({ left: step * direction, behavior: 'smooth' });
    }

    function start() {
        stop();
        if (!paused) timer = window.setInterval(() => advance(1), interval);
    }
    function stop() {
        if (timer) window.clearInterval(timer);
        timer = null;
    }

    const prev = wrap.querySelector('.tourist-prev');
    const next = wrap.querySelector('.tourist-next');
    if (prev) prev.addEventListener('click', () => { advance(-1); start(); });
    if (next) next.addEventListener('click', () => { advance(1); start(); });
    wrap.addEventListener('mouseenter', () => { paused = true; stop(); });
    wrap.addEventListener('mouseleave', () => { paused = false; start(); });
    wrap.addEventListener('focusin', () => { paused = true; stop(); });
    wrap.addEventListener('focusout', () => { paused = false; start(); });
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
