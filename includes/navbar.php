
<?php
/**
 * Himachal Stay - Main Navigation
 * Destination dropdown with local destination thumbnails.
 */

if (!function_exists('hs_destination_image')) {
    function hs_destination_image(string $slug): string
    {
        // First image for each destination, stored in assets/destination-icons/.
        $images = [
            'shimla' => 'shimla_1.jpg',
            'manali' => 'manali_1.jpg',
            'spiti' => 'spiti_1.jpg',
            'kinnaur' => 'kinnaur_1.jpg',
            'dharamshala' => 'dharamshala_1.jpg',

            'kufri' => 'kufri_1.jpg',
            'narkanda' => 'narkanda_1.jpg',
            'tattapani' => 'tattapani_1.jpg',
            'mashobra' => 'mashobra_1.jpg',
            'chail' => 'chail_1.jpg',

            'rohtang-pass' => 'rohtang_pass_1.jpg',
            'atal-tunnel' => 'atal_tunnel_1.jpg',
            'solang-valley' => 'solang_valley_1.jpg',
            'kasol' => 'kasol_1.jpg',
            'manikaran' => 'manikaran_1.jpg',
            'sissu' => 'sissu_1.jpg',
            'koksar' => 'khoksar_1.jpg',

            'chitkul' => 'chitkul_1.jpg',
            'kalpa' => 'kalpa_1.jpg',
            'sangla' => 'sangla_1.jpg',
            'rakcham' => 'rakcham_1.jpg',

            'mcleod-ganj' => 'mcleodganj_1.jpg',
            'khajjiar' => 'khajjiar_1.jpg',
            'dalhousie' => 'dalhousie_1.jpg',
            'cricket-stadium' => 'cricket_stadium_1.jpg',
            'bhagsu-waterfall' => 'bhagsu_waterfall_1.jpg',

            'nako-lake' => 'nako_lake_1.jpg',
            'tabo' => 'tabo_1.jpg',
            'kaza' => 'kaza_1.jpg',
            'key-monastery' => 'key_monastery_1.jpg',
            'langza' => 'langza_1.jpg',
            'hikkim' => 'hikkim_1.jpg',
            'chicham-bridge' => 'chicham_bridge_1.jpg',
        ];

        $filename = $images[$slug] ?? 'shimla_1.jpg';

        // Resolve the project base so the URL works from every PHP page.
        $scriptName = str_replace('\\\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $basePath = rtrim(dirname($scriptName), '/');
        if ($basePath === '.' || $basePath === '/') {
            $basePath = '';
        }

        return $basePath . '/assets/destination-icons/' . rawurlencode($filename);
    }
}

if (!function_exists('hs_destination_link')) {
    function hs_destination_link(string $slug, string $name): void
    {
        $image = hs_destination_image($slug);
        $url = 'destination-details.php?destination=' . rawurlencode($slug);
        ?>
        <a class="destination-image-link"
           href="<?php echo htmlspecialchars($url, ENT_QUOTES, 'UTF-8'); ?>">

            <img
                src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>"
                alt="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
                width="34"
                height="34"
                loading="lazy"
                onerror="this.style.display='none';"
            >

            <span class="destination-link-name">
                <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>
            </span>
        </a>
        <?php
    }
}
?>

<style>
/* Destination dropdown image styling */
.destination-mega .destination-image-link {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 38px;
    padding: 4px 0;
    color: inherit;
    text-decoration: none;
    line-height: 1.25;
}


.destination-mega .destination-image-link img {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px;
    flex: 0 0 34px;
    object-fit: cover;
    border-radius: 50% !important;
    display: block;
    overflow: hidden;
}


.destination-mega .destination-link-name {
    display: inline-block;
}

.destination-mega .destination-image-link:hover .destination-link-name {
    color: #1683ff;
}

/* Hide the old blue bullet only in destination menu */
.destination-mega .destination-image-link::before {
    display: none !important;
}

/* Force circular destination thumbnails */
.site-header .destination-mega .destination-image-link img {
    width: 34px !important;
    height: 34px !important;
    min-width: 34px !important;
    max-width: 34px !important;
    flex: 0 0 34px !important;
    object-fit: cover !important;
    border-radius: 50% !important;
    display: block !important;
}

</style>

<header class="site-header">

    <div class="header-top">
        <div class="container-fluid header-container">

            <a class="brand" href="index.php">
                <img
                    class="site-logo"
                    src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png"
                    alt="HimachalStay"
                >
            </a>

            <form class="header-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    placeholder="Find Your Perfect Himachal Tour Package"
                >
            </form>

            <div class="header-actions">
                <a href="contact.php" class="help-link">Need Help?</a>
                <span class="divider"></span>

                <button class="language-btn" type="button" data-dropdown-button>
                    <i class="fa-solid fa-globe"></i>
                    EN
                    <i class="fa-solid fa-caret-down"></i>
                </button>

                <a href="#" class="login-btn">
                    <i class="fa-solid fa-user"></i>
                    Login
                </a>
            </div>

            <button
                class="navbar-toggler menu-toggle"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileMenu"
                aria-label="Open menu"
            >
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>
    </div>

    <nav class="header-nav">
        <div class="container-fluid header-container">

            <ul class="main-menu">

                <li>
                    <a class="active" href="index.php">Home</a>
                </li>

                <!-- DESTINATIONS DROPDOWN -->
                <li class="has-mega">

                    <a href="destinations.php">
                        Destinations
                        <i class="fa-solid fa-caret-down"></i>
                    </a>

                    <div class="destination-mega">
                        <div class="destination-mega-inner">

                            <!-- POPULAR -->
                            <div>
                                <h4>Popular</h4>

                                <?php hs_destination_link('shimla', 'Shimla'); ?>
                                <?php hs_destination_link('manali', 'Manali'); ?>
                                <?php hs_destination_link('spiti', 'Spiti'); ?>
                                <?php hs_destination_link('kinnaur', 'Kinnaur'); ?>
                                <?php hs_destination_link('dharamshala', 'Dharamshala'); ?>
                            </div>

                            <!-- SHIMLA -->
                            <div>
                                <h4>Shimla</h4>

                                <?php hs_destination_link('kufri', 'Kufri'); ?>
                                <?php hs_destination_link('narkanda', 'Narkanda'); ?>
                                <?php hs_destination_link('tattapani', 'Tattapani'); ?>
                                <?php hs_destination_link('mashobra', 'Mashobra'); ?>
                                <?php hs_destination_link('chail', 'Chail'); ?>
                            </div>

                            <!-- MANALI -->
                            <div>
                                <h4>Manali</h4>

                                <?php hs_destination_link('rohtang-pass', 'Rohtang Pass'); ?>
                                <?php hs_destination_link('atal-tunnel', 'Atal Tunnel'); ?>
                                <?php hs_destination_link('solang-valley', 'Solang Valley'); ?>
                                <?php hs_destination_link('kasol', 'Kasol'); ?>
                                <?php hs_destination_link('manikaran', 'Manikaran'); ?>
                                <?php hs_destination_link('sissu', 'Sissu'); ?>
                                <?php hs_destination_link('koksar', 'Koksar'); ?>
                            </div>

                            <!-- KINNAUR -->
                            <div>
                                <h4>Kinnaur</h4>

                                <?php hs_destination_link('chitkul', 'Chitkul'); ?>
                                <?php hs_destination_link('kalpa', 'Kalpa'); ?>
                                <?php hs_destination_link('sangla', 'Sangla'); ?>
                                <?php hs_destination_link('rakcham', 'Rakcham'); ?>
                            </div>

                            <!-- DHARAMSHALA -->
                            <div>
                                <h4>Dharamshala</h4>

                                <?php hs_destination_link('mcleod-ganj', 'McLeod Ganj'); ?>
                                <?php hs_destination_link('khajjiar', 'Khajjiar'); ?>
                                <?php hs_destination_link('dalhousie', 'Dalhousie'); ?>
                                <?php hs_destination_link('cricket-stadium', 'Cricket Stadium'); ?>
                                <?php hs_destination_link('bhagsu-waterfall', 'Bhagsu Waterfall'); ?>
                            </div>

                            <!-- LAHAUL & SPITI -->
                            <div>
                                <h4>Lahaul &amp; Spiti</h4>

                                <?php hs_destination_link('nako-lake', 'Nako Lake'); ?>
                                <?php hs_destination_link('tabo', 'Tabo'); ?>
                                <?php hs_destination_link('kaza', 'Kaza'); ?>
                                <?php hs_destination_link('key-monastery', 'Key Monastery'); ?>
                                <?php hs_destination_link('langza', 'Langza'); ?>
                                <?php hs_destination_link('hikkim', 'Hikkim'); ?>
                                <?php hs_destination_link('chicham-bridge', 'Chicham Bridge'); ?>
                            </div>

                        </div>
                    </div>
                </li>

                <!-- TOUR PACKAGES -->
                <li class="has-mega">

                    <a href="tour-category.php?cat=all-tour-packages">
                        Himachal Tour Packages
                        <i class="fa-solid fa-caret-down"></i>
                    </a>

                    <div class="destination-mega package-mega">
                        <div class="destination-mega-inner package-mega-inner">

                            <div>
                                <h4>Popular Packages</h4>
                                <a href="tour-details.php?tour=shimla-manali-tour-package"><span>●</span> Shimla Manali Tour Package</a>
                                <a href="tour-details.php?tour=manali-tour-package"><span>●</span> Manali Tour Package</a>
                                <a href="tour-details.php?tour=complete-himachal-tour-packages"><span>●</span> Complete Himachal Tour</a>
                                <a href="tour-details.php?tour=himachal-honeymoon-package"><span>●</span> Himachal Honeymoon Package</a>
                                <a href="tour-details.php?tour=spiti-valley-tour-package"><span>●</span> Spiti Valley Tour Package</a>
                            </div>

                            <div>
                                <h4>Weekend Trips</h4>
                                <a href="tour-details.php?tour=shimla-local-sightseeing"><span>●</span> Shimla Local Sightseeing</a>
                                <a href="tour-details.php?tour=manali-local-sightseeing"><span>●</span> Manali Local Sightseeing</a>
                                <a href="tour-details.php?tour=dharamshala-local-sightseeing"><span>●</span> Dharamshala Local Sightseeing</a>
                                <a href="tour-details.php?tour=chitkul-sightseeing"><span>●</span> Chitkul Weekend Trip</a>
                            </div>

                            <div>
                                <h4>By Destination</h4>
                                <a href="tour-category.php?cat=shimla-packages"><span>●</span> Shimla Packages</a>
                                <a href="tour-category.php?cat=manali-packages"><span>●</span> Manali Packages</a>
                                <a href="tour-category.php?cat=kinnaur-packages"><span>●</span> Kinnaur Packages</a>
                                <a href="tour-category.php?cat=dharamshala-packages"><span>●</span> Dharamshala Packages</a>
                                <a href="tour-category.php?cat=lahaul-spiti-packages"><span>●</span> Lahaul &amp; Spiti Packages</a>
                            </div>

                            <div>
                                <h4>Tour Type</h4>
                                <a href="tour-category.php?cat=family-tour"><span>●</span> Family Tour</a>
                                <a href="tour-category.php?cat=honeymoon-tour"><span>●</span> Honeymoon Tour</a>
                                <a href="tour-category.php?cat=adventure-tour"><span>●</span> Adventure Tour</a>
                                <a href="tour-category.php?cat=group-tour"><span>●</span> Group Tour</a>
                                <a href="tour-category.php?cat=solo-tour"><span>●</span> Solo Tour</a>
                            </div>

                            <div>
                                <h4>Adventure Experiences</h4>
                                <a href="tour-category.php?cat=river-rafting"><span>●</span> River Rafting</a>
                                <a href="tour-category.php?cat=paragliding"><span>●</span> Paragliding</a>
                                <a href="tour-category.php?cat=trekking-camping"><span>●</span> Trekking &amp; Camping</a>
                                <a href="tour-category.php?cat=skiing-snowboarding"><span>●</span> Skiing &amp; Snowboarding</a>
                                <a href="tour-category.php?cat=atv-rides"><span>●</span> ATV Rides</a>
                            </div>

                            <div>
                                <h4>Quick Links</h4>
                                <a href="tour-category.php?cat=all-tour-packages"><span>●</span> All Tour Packages</a>
                                <a href="tour-category.php?cat=custom-himachal-itinerary"><span>●</span> Custom Himachal Itinerary</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Taxi Booking</a>
                                <a href="blog.php"><span>●</span> Travel Guides</a>
                                <a href="contact.php"><span>●</span> Contact Tour Expert</a>
                            </div>

                        </div>
                    </div>
                </li>

                <!-- TAXI -->
                <li class="has-mega">

                    <a href="#">
                        Taxi
                        <i class="fa-solid fa-caret-down"></i>
                    </a>

                    <div class="destination-mega taxi-mega">
                        <div class="destination-mega-inner taxi-mega-inner">

                            <div>
                                <h4>Taxi Type</h4>
                                <a href="tour-category.php?cat=taxi-sedan"><span>●</span> Sedan</a>
                                <a href="tour-category.php?cat=taxi-ertiga"><span>●</span> Ertiga</a>
                                <a href="tour-category.php?cat=taxi-innova"><span>●</span> Innova</a>
                                <a href="tour-category.php?cat=taxi-tempo"><span>●</span> Tempo Traveller</a>
                            </div>

                            <div>
                                <h4>Popular Routes</h4>
                                <a href="tour-category.php?cat=taxi-booking&amp;route=Delhi%20to%20Shimla"><span>●</span> Delhi to Shimla</a>
                                <a href="tour-category.php?cat=taxi-booking&amp;route=Delhi%20to%20Manali"><span>●</span> Delhi to Manali</a>
                                <a href="tour-category.php?cat=taxi-booking&amp;route=Chandigarh%20to%20Shimla"><span>●</span> Chandigarh to Shimla</a>
                                <a href="tour-category.php?cat=taxi-booking&amp;route=Chandigarh%20to%20Manali"><span>●</span> Chandigarh to Manali</a>
                                <a href="tour-category.php?cat=taxi-booking&amp;route=Manali%20to%20Spiti"><span>●</span> Manali to Spiti</a>
                            </div>

                            <div>
                                <h4>Local Sightseeing</h4>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Shimla Local Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Manali Local Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Dharamshala Local Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Kinnaur Local Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Spiti Local Taxi</a>
                            </div>

                            <div>
                                <h4>Airport &amp; Station</h4>
                                <a href="contact.php"><span>●</span> Chandigarh Airport Pickup</a>
                                <a href="contact.php"><span>●</span> Delhi Airport Pickup</a>
                                <a href="contact.php"><span>●</span> Kalka Railway Station</a>
                                <a href="contact.php"><span>●</span> Pathankot Railway Station</a>
                                <a href="contact.php"><span>●</span> Amritsar Airport Pickup</a>
                            </div>

                            <div>
                                <h4>Trip Plans</h4>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> One Way Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Round Trip Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Multi-Day Taxi</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Family Taxi Package</a>
                                <a href="tour-category.php?cat=taxi-booking"><span>●</span> Group Taxi Package</a>
                            </div>

                            <div>
                                <h4>Quick Booking</h4>
                                <a href="https://wa.me/+919816075319"><span>●</span> WhatsApp Taxi Booking</a>
                                <a href="tel:+919816075319"><span>●</span> Call For Taxi</a>
                                <a href="mailto:info@himachalstay.in"><span>●</span> Mail Taxi Enquiry</a>
                                <a href="contact.php"><span>●</span> Custom Route Request</a>
                            </div>

                        </div>
                    </div>
                </li>

                <li>
                    <a href="about.php">About Us</a>
                </li>

                <!-- RESOURCES -->
                <li class="has-dropdown">

                    <a href="#">
                        Resources
                        <i class="fa-solid fa-caret-down"></i>
                    </a>

                    <ul class="simple-dropdown">
                        <li><a href="blog.php">Travel Blogs</a></li>
                        <li><a href="glossary.php">Travel Glossary</a></li>
                        <li><a href="web-stories.php">Web Stories</a></li>
                    </ul>
                </li>

                <li>
                    <a href="contact.php">Contact</a>
                </li>

            </ul>

            <a class="nav-whatsapp" href="https://wa.me/+919816075319">
                <i class="fa-brands fa-whatsapp"></i>
                <span>
                    WhatsApp
                    <strong>+91 9816075319</strong>
                </span>
            </a>

        </div>
    </nav>
</header>

<!-- MOBILE MENU -->
<div class="offcanvas offcanvas-end mobile-panel" tabindex="-1" id="mobileMenu">

    <div class="offcanvas-header">
        <a class="brand text-white" href="index.php">
            <img
                class="site-logo"
                src="https://himachalstay.in/wp-content/uploads/2024/03/HimachalStay-new-logo.png"
                alt="HimachalStay"
            >
        </a>

        <button
            type="button"
            class="btn-close btn-close-white"
            data-bs-dismiss="offcanvas"
            aria-label="Close"
        ></button>
    </div>

    <div class="offcanvas-body">
        <a href="index.php">Home</a>
        <a href="destinations.php">Destinations</a>
        <a href="tour-category.php?cat=all-tour-packages">Himachal Tour Packages</a>
        <a href="tour-category.php?cat=taxi-booking">Taxi</a>
        <a href="about.php">About Us</a>
        <a href="blog.php">Travel Blogs</a>
        <a href="https://himachalstay.in/glossary/">Travel Glossary</a>
        <a href="web-stories.php">Web Stories</a>
        <a href="contact.php">Contact</a>
    </div>

</div>

