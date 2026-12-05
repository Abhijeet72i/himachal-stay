<?php
require_once __DIR__ . '/config.php';

/**
 * Resolve destination images to the real local file and build a browser URL.
 * This avoids depending on a possibly outdated IMG_BASE path.
 */
if (!function_exists('hs_destination_image_url')) {
    function hs_destination_image_url($imageName, $fallbackSlug = 'shimla')
    {
        static $imageIndex = null;
        static $urlBase = null;

        $imageName = basename(trim((string)$imageName));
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

        if ($imageIndex === null) {
            $imageIndex = [];

            // Search likely destination/media folders first.
            $preferred = [
                __DIR__ . '/assets/popular-destinations',
                __DIR__ . '/assets/destination-icons',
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

            $skipDirs = ['.git', 'node_modules', 'vendor', 'cache', 'tmp', 'temp', 'backup', 'backups', 'migration-backup'];

            foreach ($preferred as $root) {
                if (!is_dir($root)) {
                    continue;
                }

                $rootReal = realpath($root);
                if (!$rootReal) {
                    continue;
                }

                try {
                    $directory = new RecursiveDirectoryIterator(
                        $rootReal,
                        FilesystemIterator::SKIP_DOTS
                    );
                    $filter = new RecursiveCallbackFilterIterator(
                        $directory,
                        static function ($current) use ($skipDirs) {
                            if ($current->isDir() && in_array(strtolower($current->getFilename()), $skipDirs, true)) {
                                return false;
                            }
                            return true;
                        }
                    );
                    $iterator = new RecursiveIteratorIterator(
                        $filter,
                        RecursiveIteratorIterator::LEAVES_ONLY
                    );

                    foreach ($iterator as $file) {
                        if (!$file->isFile()) {
                            continue;
                        }
                        $key = strtolower($file->getFilename());
                        if (!isset($imageIndex[$key])) {
                            $imageIndex[$key] = $file->getPathname();
                        }
                    }
                } catch (Throwable $e) {
                    // Continue with other directories if a folder is unreadable.
                }
            }
        }

        $foundPath = $imageIndex[strtolower($imageName)] ?? null;
        if (!$foundPath && strtolower($imageName) === 'shimla_1.jpg') {
            $foundPath = $imageIndex['shimla1.jpg'] ?? null;
        }
        if ($foundPath && is_file($foundPath)) {
            $relative = str_replace('\\', '/', substr($foundPath, strlen(__DIR__)));
            if ($relative !== '' && $relative[0] !== '/') {
                $relative = '/' . $relative;
            }
            return $urlBase . $relative;
        }

        // The existing navigation uses these real destination thumbnails.
        // Use them when legacy Image-xx filenames are not present locally.
        $destinationImages = [
            'shimla' => 'shimla.jpg',
            'manali' => 'manali.jpg',
            'spiti' => 'spiti.jpg',
            'kinnaur' => 'kinnaur.jpg',
            'dharamshala' => 'dharamshala.jpg',
        ];

        $fallbackSlug = strtolower(trim((string)$fallbackSlug));
        if (!isset($destinationImages[$fallbackSlug])) {
            $fallbackSlug = 'shimla';
        }

        $fallbackFile = $destinationImages[$fallbackSlug];
        $fallbackDiskPath = __DIR__ . '/assets/destination-icons/' . $fallbackFile;
        if (is_file($fallbackDiskPath)) {
            return $urlBase . '/assets/destination-icons/' . rawurlencode($fallbackFile);
        }

        // Last fallback for setups using a configured image CDN/base.
        if (defined('IMG_BASE') && IMG_BASE !== '') {
            return rtrim((string)IMG_BASE, '/') . '/' . rawurlencode($imageName);
        }

        return $urlBase . '/assets/destination-icons/' . rawurlencode($fallbackFile);
    }
}


function hs_destination_slug($value)
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($value)), '-');
}

$destinationsData = [
    'shimla' => [
        'name' => 'Dharamshala Cricket Stadium',
        'chips' => ['Region - Dharamshala', 'Currency - INR ₹', 'Language - Hindi, English'],
        'description' => 'A spectacular cricket venue set against the Dhauladhar mountain range.',
        'gallery' => ['cricket_stadium_1.jpg', 'cricket_stadium_2.jpg', 'cricket_stadium_3.jpg'],
        'places' => [],
        'video' => 'cricket-stadium.mp4',
        'tours' => ['complete-himachal-tour-packages', 'shimla-manali-tour-package', 'shimla-local-sightseeing'],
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

$slug = 'cricket-stadium'; // Individual place page.
$baseSlug = 'dharamshala';
$destination = $destinationsData['shimla'];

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
            <h2>Recent Customer Experience in <?php echo htmlspecialchars($destination['name']); ?></h2>
            <p>Sample review content for the page design. Please replace with genuine customer feedback before publishing.</p>
        </div>
        <?php
                        $destinationReviews = [
                ['Aarav Sharma', 'Delhi', 'Our visit to Dharamshala Cricket Stadium was memorable. A spectacular cricket venue set against the Dhauladhar mountain range.', 'AS'],
                ['Meera Kapoor', 'Chandigarh', 'We enjoyed Dharamshala Cricket Stadium with our family. A lovely experience with peaceful surroundings. The travel arrangements made the visit comfortable for our family.', 'MK'],
                ['Rohan Verma', 'Jaipur', 'Dharamshala Cricket Stadium was a great addition to our Himachal trip. We enjoyed exploring the local area and learning about the place. It was a memorable break from our regular routine.', 'RV'],
                ['Simran Kaur', 'Ludhiana', 'The time we spent in Dharamshala Cricket Stadium was refreshing. The mountain views were the highlight. The visit was relaxing and the overall experience was enjoyable.', 'SK'],
                ['Ishita Gupta', 'New Delhi', 'I would happily recommend Dharamshala Cricket Stadium to anyone planning a Himachal holiday. A wonderful destination for a short holiday. I would love to come back and explore more nearby places.', 'IG'],
            ];
        ?>
        <div class="destination-review-grid">
            <?php foreach ($destinationReviews as $review): ?>
                <article class="destination-review-card">
                    <div class="destination-review-stars" aria-label="5 stars">★★★★★</div>
                    <p>“<?php echo htmlspecialchars($review[2], ENT_QUOTES, 'UTF-8'); ?>”</p>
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
                <h2>Experience <?php echo htmlspecialchars($destination['name']); ?></h2>
            </div>
            <div class="destination-video-card">
                <video class="destination-experience-video" controls preload="metadata" playsinline>
                    <source src="<?php echo htmlspecialchars(hs_destination_image_url($destination['video'], $baseSlug), ENT_QUOTES, 'UTF-8'); ?>" type="video/mp4">
                    Your browser does not support the video tag.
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

<style>
.destination-video-heading { text-align: center; margin: 0 0 24px; }
.destination-video-heading h2 { font-weight: 800; }
.destination-experience-video {
    display: block;
    width: 100%;
    max-height: 720px;
    aspect-ratio: 16 / 9;
    object-fit: cover;
    border-radius: 14px;
    background: #111;
}
.destination-review-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(220px, 1fr));
    gap: 20px;
    padding: 24px 0;
}
.destination-review-card {
    border: 1px solid #e7e7e7;
    border-radius: 18px;
    padding: 24px;
    background: #fff;
    box-shadow: 0 8px 24px rgba(0,0,0,.04);
}
.destination-review-stars { color: #f4ad2f; letter-spacing: 2px; font-size: 20px; }
.destination-review-card > p { color: #4d5560; line-height: 1.7; min-height: 120px; }
.destination-review-author { display: flex; align-items: center; gap: 12px; }
.destination-review-avatar {
    width: 44px; height: 44px; border-radius: 50%; display: grid; place-items: center;
    background: #eaf3ff; color: #287fe5; font-weight: 700; flex: 0 0 44px;
}
.destination-review-author strong, .destination-review-author small { display: block; }
.destination-review-author small { color: #818791; margin-top: 4px; }
@media (max-width: 1200px) {
    .destination-review-grid { grid-template-columns: repeat(3, minmax(220px, 1fr)); }
}
@media (max-width: 768px) {
    .destination-review-grid { grid-template-columns: 1fr; }
    .destination-review-card > p { min-height: 0; }
}
</style>

<?php require __DIR__ . '/includes/footer.php'; ?>
