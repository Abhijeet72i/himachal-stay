<?php require_once __DIR__ . '/config.php'; require_once __DIR__ . '/app/published-content-library-v1.php'; if (!function_exists('hs_e')) { function hs_e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); } } ?>

<?php
// Build root-relative URLs for destination images, even when this page
// is included by index.php or opened directly as /staging2/home.php.
$homeAssetBase = str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$homeAssetBase = rtrim($homeAssetBase, '/');
if ($homeAssetBase === '.' || $homeAssetBase === '/') {
    $homeAssetBase = '';
}
?>
<section class="hero-home">
    <div class="hero-bg" data-gallery-key="homepage_hero"></div>
    <div class="container">
        <div class="hero-copy">
            <h1>Himachal Awaits: <span class="gradient-text">Where the Mountains Whisper</span></h1>
            <p>Let the Mountains Be Your Guide Dream Trip Today!</p>
        </div>
    </div>
</section>

<section class="booking-shell">
    <div class="container">
        <div class="booking-card">
            <ul class="booking-tabs">
                <li class="active" data-booking-tab="tours"><i class="fa-solid fa-suitcase-rolling"></i> Tours</li>
                <li data-booking-tab="hotels"><i class="fa-solid fa-bed"></i> Hotels</li>
                <li data-booking-tab="taxi"><i class="fa-solid fa-taxi"></i> Taxi</li>
                <li data-booking-tab="experience"><i class="fa-solid fa-wave-square"></i> Experience</li>
            </ul>
            <form class="booking-form active" data-booking-form="tours">
                <div class="booking-field booking-select-field" data-booking-select>
                    <button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-regular fa-compass"></i><span><strong data-booking-label>Select</strong><small>Destination</small></span></button>
                    <div class="booking-dropdown destination-dropdown"><label class="booking-dropdown-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" placeholder="Type Your Destination" data-booking-search></label><ul>
                        <?php foreach(['Shimla'=>'02','Manali'=>'04','Spiti'=>'03','Kinnaur'=>'02','Dharamshala'=>'03'] as $name=>$count): ?><li data-booking-option="<?=hs_e($name)?>"><span><strong><?=hs_e($name)?></strong><small>Destination</small></span><em><?=hs_e($count)?><br>Tour</em></li><?php endforeach; ?>
                    </ul></div>
                </div>
                <label class="booking-field booking-date-field"><i class="fa-regular fa-calendar-days"></i><span><strong data-booking-date-label>17 June</strong><small data-booking-day-label>Wednesday 2026</small></span><input type="date" value="2026-06-17" min="2026-06-17" data-booking-date><div class="booking-calendar" data-booking-calendar><div class="booking-calendar-head"><button type="button" data-calendar-prev aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button><strong data-calendar-title>Jun 2026</strong><button type="button" data-calendar-next aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button></div><div class="booking-calendar-week"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div><div class="booking-calendar-days" data-calendar-days></div><div class="booking-calendar-actions"><button type="button" data-calendar-cancel>Cancel</button><button type="button" data-calendar-apply>Apply</button></div></div></label>
                <div class="booking-field booking-select-field tour-type-field" data-booking-select><button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-solid fa-list-ul"></i><span><strong data-booking-label>Select</strong><small>Tour Types</small></span></button><div class="booking-dropdown tour-type-dropdown"><ul><?php foreach(['Adventure Tour','Family Tour','Group Tour','Solo Tour'] as $type): ?><li data-booking-option="<?=hs_e($type)?>"><?=hs_e($type)?></li><?php endforeach; ?></ul></div></div>
                <button type="button"><i class="fa-solid fa-magnifying-glass"></i> SEARCH</button>
            </form>
            <form class="booking-form hotel-booking-form" data-booking-form="hotels" hidden>
                <div class="booking-field booking-select-field" data-booking-select><button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-regular fa-compass"></i><span><strong data-booking-label>Where to?</strong><small>Destination</small></span></button><div class="booking-dropdown hotel-destination-dropdown"><label class="booking-dropdown-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" placeholder="Type Your Destination" data-booking-search></label><ul><?php foreach(['Shimla'=>'SH','Manali'=>'MN','Dharamshala'=>'DH','Kinnaur'=>'KI','Spiti'=>'SP'] as $name=>$code): ?><li data-booking-option="<?=hs_e($name)?>"><span><strong><?=hs_e($name)?></strong><small>Himachal Pradesh</small></span><em><?=hs_e($code)?></em></li><?php endforeach; ?></ul></div></div>
                <label class="booking-field hotel-date-field" data-hotel-date-open><i class="fa-regular fa-calendar-days"></i><span><strong data-hotel-checkin-label>18 June</strong><small>Check-In</small></span></label>
                <label class="booking-field hotel-date-field" data-hotel-date-open><i class="fa-regular fa-calendar-days"></i><span><strong data-hotel-checkout-label>20 June</strong><small>Check-Out</small></span><div class="booking-calendar hotel-range-calendar" data-hotel-calendar><div class="hotel-calendar-months" data-hotel-calendar-months></div><div class="booking-calendar-actions hotel-calendar-actions"><span data-hotel-range-label>18-Jun-2026 - 20-Jun-2026</span><button type="button" data-hotel-calendar-cancel>Cancel</button><button type="button" data-hotel-calendar-apply>Apply</button></div></div></label>
                <div class="booking-field guest-room-field" data-guest-room><button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-solid fa-headset"></i><span><strong data-guest-summary>1 Adults, 0 Child</strong><small>1 Room</small></span></button><div class="guest-room-dropdown"><h4>Guest &amp; Room</h4><p>Start the journey with someone special.</p><div class="room-card"><strong>Room-1</strong><div><span>Adult<small>16 years+</small></span><button type="button" data-step="adult" data-dir="-1">âˆ’</button><b data-adult-count>1</b><button type="button" data-step="adult" data-dir="1">+</button></div><div><span>Children<small>0-16 years</small></span><button type="button" data-step="child" data-dir="-1">âˆ’</button><b data-child-count>0</b><button type="button" data-step="child" data-dir="1">+</button></div></div><button type="button" class="add-room-btn">+ Add Another Room</button></div></div>
                <button type="button"><i class="fa-solid fa-magnifying-glass"></i> SEARCH</button>
            </form>
            <form class="booking-form taxi-booking-form" data-booking-form="taxi" hidden>
                <div class="booking-field booking-select-field taxi-type-field" data-booking-select><button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-solid fa-taxi"></i><span><strong data-booking-label>Select</strong><small>Taxi Type</small></span></button><div class="booking-dropdown tour-type-dropdown"><ul><?php foreach(['Sedan','Ertiga / SUV','Innova Crysta','Tempo Traveller','4x4 SUV'] as $type): ?><li data-booking-option="<?=hs_e($type)?>"><?=hs_e($type)?></li><?php endforeach; ?></ul></div></div>
                <label class="booking-field taxi-date-field" data-taxi-date-open><i class="fa-regular fa-calendar-days"></i><span><strong data-taxi-date-label>17 June</strong><small data-taxi-day-label>Wednesday 2026</small></span><div class="booking-calendar" data-taxi-calendar><div class="booking-calendar-head"><button type="button" data-taxi-calendar-prev aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button><strong data-taxi-calendar-title>Jun 2026</strong><button type="button" data-taxi-calendar-next aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button></div><div class="booking-calendar-week"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div><div class="booking-calendar-days" data-taxi-calendar-days></div><div class="booking-calendar-actions"><button type="button" data-taxi-calendar-cancel>Cancel</button><button type="button" data-taxi-calendar-apply>Apply</button></div></div></label>
                <button type="button"><i class="fa-solid fa-magnifying-glass"></i> BOOK NOW</button>
            </form>
            <form class="booking-form experience-booking-form" data-booking-form="experience" hidden>
                <div class="booking-field booking-select-field" data-booking-select data-experience-destination-select><button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-regular fa-compass"></i><span><strong data-booking-label>Select</strong><small>Destination</small></span></button><div class="booking-dropdown destination-dropdown"><label class="booking-dropdown-search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" placeholder="Type Your Destination" data-booking-search></label><ul><?php foreach(['Shimla'=>'08','Manali'=>'10','Spiti'=>'04','Kinnaur'=>'04','Dharamshala'=>'07'] as $name=>$count): ?><li data-booking-option="<?=hs_e($name)?>"><span><strong><?=hs_e($name)?></strong><small>Destination</small></span><em><?=hs_e($count)?><br>Exp</em></li><?php endforeach; ?></ul></div></div>
                <div class="booking-field booking-select-field experience-category-field" data-booking-select><button type="button" class="booking-field-trigger" aria-expanded="false"><i class="fa-solid fa-list-ul"></i><span><strong data-booking-label>Select</strong><small>Activity Category</small></span></button><div class="booking-dropdown tour-type-dropdown"><ul data-experience-category-list><?php foreach(['River Rafting','Paragliding','Ziplining','Jungle Safari','Trekking & Camping','Zorbing','Skiing & Snowboarding','Ice Skating','ATV Rides'] as $type): ?><li data-booking-option="<?=hs_e($type)?>"><?=hs_e($type)?></li><?php endforeach; ?></ul></div></div>
                <label class="booking-field experience-date-field" data-experience-date-open><i class="fa-regular fa-calendar-days"></i><span><strong data-experience-date-label>17 June</strong><small data-experience-day-label>Wednesday 2026</small></span><div class="booking-calendar" data-experience-calendar><div class="booking-calendar-head"><button type="button" data-experience-calendar-prev aria-label="Previous month"><i class="fa-solid fa-chevron-left"></i></button><strong data-experience-calendar-title>Jun 2026</strong><button type="button" data-experience-calendar-next aria-label="Next month"><i class="fa-solid fa-chevron-right"></i></button></div><div class="booking-calendar-week"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div><div class="booking-calendar-days" data-experience-calendar-days></div><div class="booking-calendar-actions"><button type="button" data-experience-calendar-cancel>Cancel</button><button type="button" data-experience-calendar-apply>Apply</button></div></div></label>
                <button type="button"><i class="fa-solid fa-magnifying-glass"></i> SEARCH</button>
            </form>
            <p>Lowest Price Guaranteed! create your <a href="custom-himachal-itinerary.php">Custom Himachal Itinerary</a></p>
        </div>
    </div>
</section>

<section class="section offers-section">
    <div class="container"><div class="section-title"><h2>Himachal Tour Packages @ <span class="gradient-text">Upto 40% Off</span></h2><p>These extraordinary journeys showcase the best each location has to offer,<br>from iconic landmarks and breathtaking scenery to immersive cultural experiences.</p></div><div class="offers-row"><img data-gallery-key="homepage_offer_1" src="/staging2/assets/banners/tour-package-banner-1.jpg" alt="Himachal tour package banner 1"><img data-gallery-key="homepage_offer_2" src="/staging2/assets/banners/tour-package-banner-2.jpg" alt="Himachal tour package banner 2"><img data-gallery-key="homepage_offer_3" src="/staging2/assets/banners/tour-package-banner-3.jpg" alt="Himachal tour package banner 3"></div></div>
</section>

<section class="section destination-section">
    <div class="container"><div class="section-title featured-destination-title"><h2>Explore Popular Destinations In <span class="gradient-text">Himachal Pradesh</span></h2></div><div class="swiper clean-destination-slider destination-panel active"><div class="swiper-wrapper">
    <?php foreach ([
        ['Shimla', 'shimla_1.jpg'],
        ['Manali', 'manali_1.jpg'],
        ['Spiti', 'spiti_1.jpg'],
        ['Kinnaur', 'kinnaur_1.jpg'],
        ['Dharamshala', 'dharamshala_1.jpg'],
    ] as $destination): ?>
        <div class="swiper-slide">
            <a href="destination.php?destination=<?=tour_slug($destination[0])?>" class="clean-destination-card">
                <img
                    loading="lazy"
                    decoding="async"
                    src="<?=hs_e($homeAssetBase . '/assets/popular-destinations/' . $destination[1])?>"
                    alt="<?=hs_e($destination[0])?>"
                >
                <h3><i class="fa-solid fa-location-dot"></i><?=hs_e($destination[0])?></h3>
                <p>01 tours | 297 departure<br>15,777 guest travelled.</p>
            </a>
        </div>
    <?php endforeach; ?></div><div class="destination-pagination swiper-pagination"></div></div></div>
</section>

<section class="service-light"><div class="container"><h2>Explore the <span class="gradient-text">Enchanting Himalayas</span> with Us.</h2><div class="thin-line"></div><div class="service-three"><article><span class="yellow"><i class="fa-solid fa-award"></i></span><div><h3>Tour Guide</h3><p>Navigate Himachal's hidden trails and cultural treasures with expert guidance.</p></div></article><article><span class="cyan"><i class="fa-solid fa-percent"></i></span><div><h3>Friendly Price</h3><p>Affordable exclusive tours and incredible value for unforgettable memories.</p></div></article><article><span class="yellow"><i class="fa-solid fa-wallet"></i></span><div><h3>Reliable Tour Package</h3><p>Hotels, food, pickup n drop and round the clock service included.</p></div></article></div><a class="discount-pill" href="#top-picks"><strong>Himachal Tour Packages<br>@ Upto 40% Off</strong><span>View All<br>Packages</span><i class="fa-solid fa-arrow-up"></i></a></div></section>

<section class="section package-section" id="top-picks"><div class="container"><div class="section-title"><h2>Top Pick In <span class="gradient-text">2026</span></h2><p>Let us handle the details, so you can focus on creating memories that will last a lifetime.</p></div><div class="package-grid exact">
<?php $popular=[['Shimla Manali Tour Package','Shimla, Manali','5 Night 6 Days','₹12,999','assets/top-pick-2026/shimla-manali-package.jpg'],['Manali Tour Package','Manali, Solang Valley','3 Nights 4 Days','₹8,999','assets/top-pick-2026/manali-package.jpg'],['Complete Himachal Tour Packages','Shimla, Manali, Kasol','8 Nights 9 Days','₹19,999','assets/top-pick-2026/complete-himachal-package.jpg']]; foreach($popular as $pkg): ?>
<article class="exact-package"><div class="exact-img"><img src="<?=hs_e($pkg[4])?>" alt="<?=hs_e($pkg[0])?>"><span>Tour</span><span>Hotel</span><span>Food</span></div><div class="exact-body"><h3><?=hs_e($pkg[0])?></h3><p class="pkg-meta package-link-meta"><i class="fa-solid fa-location-dot"></i><a href="destination.php?destination=shimla"><?=hs_e($pkg[1])?></a><b aria-hidden="true"></b><span><?=hs_e($pkg[2])?></span></p><div class="book-row"><a href="tour-details.php?tour=<?=tour_slug($pkg[0])?>">Book Now <i class="fa-solid fa-arrow-up"></i></a><div><small>price</small><strong><?=hs_e($pkg[3])?></strong></div></div><div class="card-bottom"><span class="tip-trigger"><i class="fa-regular fa-lightbulb"></i> Experience <small>i</small><em>Including local sightseeing, scenic drives, markets and viewpoints.</em></span><span class="tip-trigger"><i class="fa-solid fa-plus"></i> Inclusion <small>i</small><em>Accommodation, meals, transfers and local Himachal support.</em></span></div></div></article>
<?php endforeach; ?></div></div></section>

<section class="quote-banner" data-gallery-key="quote_banner"><div class="quote-overlay"></div><div class="container"><span>Get To Himachal Pradesh</span><h2>Find Your<br><span class="gradient-text">Himachal Haven</span></h2><h3>Escape to the Mountains</h3><p>Your Personalized Adventure Awaits With Himachal Stay!</p><a href="custom-himachal-itinerary.php">Book Tour Now!</a></div></section>

<section class="section package-section last-minute" id="last-minute"><div class="container"><div class="section-title"><h2>The Last Minute <span class="gradient-text">Deals</span></h2><p>Our top deals offer incredible savings on stays, hotels, and vacation packages.</p></div><div class="package-grid exact">
<?php $deals=[['Shimla Sightseeing','Shimla - Kufri - Narkanda','3 Days','₹10,000','assets/last-minute-deals/shimla-deal.jpg'],['Manali Sightseeing','Manali - Solang Valley - Sissu','3 Days','₹12,000','assets/last-minute-deals/manali-deal.jpg'],['Dharamshala Tour Package','Dharamshala - Mcleod Ganj','3 Days','₹15,000','assets/last-minute-deals/dharamshala-deal.jpg']]; foreach($deals as $pkg): ?>
<article class="exact-package"><div class="exact-img"><img src="<?=hs_e($pkg[4])?>" alt="<?=hs_e($pkg[0])?>"><span>Offer</span></div><div class="exact-body"><h3><?=hs_e($pkg[0])?></h3><p class="pkg-meta package-link-meta"><i class="fa-solid fa-location-dot"></i><a href="destination.php?destination=<?=tour_slug(strtok($pkg[1], ' -'))?>"><?=hs_e(strtok($pkg[1], ' -'))?></a><b aria-hidden="true"></b><span><?=hs_e($pkg[2])?></span></p><div class="book-row"><a href="tour-details.php?tour=<?=tour_slug($pkg[0])?>">Book Now <i class="fa-solid fa-arrow-up"></i></a><div><small>starting price</small><strong><?=hs_e($pkg[3])?></strong></div></div><div class="card-bottom"><span class="tip-trigger"><i class="fa-regular fa-lightbulb"></i> Experience <small>i</small><em>Scenic sightseeing with local Himachal support.</em></span><span class="tip-trigger"><i class="fa-solid fa-plus"></i> Inclusion <small>i</small><em>Private cab estimate, planning help and support.</em></span></div></div></article>
<?php endforeach; ?></div></div></section>


<!-- Custom travel package banner and trusted partner logos -->
<style>
.custom-travel-trust-section {
    max-width: 1248px;
    margin: 64px auto 76px;
    padding: 0 18px;
    font-family: inherit;
}
.custom-travel-banner {
    position: relative;
    overflow: hidden;
    min-height: 418px;
    border-radius: 18px;
    padding: 56px 34px 48px;
    color: #fff;
    text-align: center;
    background:
      radial-gradient(ellipse at 12% 20%, rgba(255,255,255,.09), transparent 34%),
      radial-gradient(ellipse at 88% 80%, rgba(0,0,0,.08), transparent 38%),
      linear-gradient(115deg, #27895d 0%, #278b5d 48%, #2c9565 100%);
    isolation: isolate;
}
.custom-travel-banner:before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    opacity: .10;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1200 520'%3E%3Cg fill='%23d9f5e7'%3E%3Cpath d='M95 105l35-35 52 8 27 29-18 22-42 2-21 30-35-8-20-24zm105 93l37-18 38 15 16 32-18 39-27 7-20-28-31-12zm110-145l44-20 44 19 9 30-31 18-37-10-30-20zm75 153l42-29 54 12 28 34-13 40-41 8-24-25-38-9zm185-115l45-26 66 6 37 29-9 31-44 8-35-19-42 2-28-16zm60 118l37-15 36 17 8 35-26 24-42-12-23-26zm105-172l57-17 56 24 12 31-36 21-54-8-31-26zm125 194l35-20 47 10 18 34-19 31-45-4-32-24zm140-115l35-16 45 12 18 30-28 23-44-8-28-20z'/%3E%3C/g%3E%3C/svg%3E");
    background-size: cover;
    background-position: center;
    pointer-events: none;
}
.custom-travel-banner h2 {
    margin: 0 0 38px;
    color: #fff;
    font-size: clamp(25px, 2.1vw, 32px);
    line-height: 1.2;
    font-weight: 800;
}
.custom-travel-search {
    display: flex;
    align-items: center;
    gap: 14px;
    max-width: 850px;
    min-height: 74px;
    margin: 0 auto 27px;
    padding: 7px;
    border: 9px solid rgba(16, 105, 66, .72);
    border-radius: 20px;
    background: #fff;
    box-shadow: 0 8px 20px rgba(0,0,0,.08);
}
.custom-travel-search .search-location-icon {
    flex: 0 0 auto;
    margin-left: 18px;
    color: #202020;
    font-size: 17px;
}
.custom-travel-search select {
    flex: 1 1 auto;
    min-width: 0;
    height: 48px;
    border: 0;
    outline: 0;
    background: #fff;
    color: #555;
    font: inherit;
    font-size: 15px;
    padding: 0 10px;
}
.custom-travel-search button {
    flex: 0 0 auto;
    min-width: 146px;
    height: 52px;
    border: 0;
    border-radius: 12px;
    padding: 0 20px;
    background: #2186ef;
    color: #fff;
    font: inherit;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    transition: background .2s ease, transform .2s ease;
}
.custom-travel-search button:hover { background: #116fd0; transform: translateY(-1px); }
.custom-travel-benefits {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 24px 42px;
    margin: 0 auto 57px;
    color: #fff;
    font-size: 15px;
    font-weight: 700;
}
.custom-travel-benefits span { display: inline-flex; align-items: center; gap: 9px; }
.custom-travel-benefits i { color: #fff; font-size: 17px; }
.custom-travel-contact {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 13px;
    min-height: 43px;
    padding: 0 29px;
    border-radius: 30px;
    background: #f4fff8;
    color: #4b5650;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    transition: transform .2s ease, box-shadow .2s ease;
}
.custom-travel-contact strong { color: #151b17; }
.custom-travel-contact:hover { transform: translateY(-2px); box-shadow: 0 8px 18px rgba(0,0,0,.12); }
.custom-trust-heading {
    margin: 96px 0 35px;
    text-align: center;
    color: #626262;
    font-size: 19px;
    line-height: 1.3;
    font-weight: 700;
}
.custom-trust-marquee {
    display: flex;
    width: 100%;
    overflow: hidden;
    position: relative;
    -webkit-mask-image: linear-gradient(to right, transparent, #000 5%, #000 95%, transparent);
    mask-image: linear-gradient(to right, transparent, #000 5%, #000 95%, transparent);
}
.custom-trust-logos {
    flex: 0 0 100%;
    display: flex;
    align-items: center;
    justify-content: space-around;
    gap: 38px;
    min-width: 100%;
    padding: 8px 18px;
    animation: trustLogoScroll 26s linear infinite;
}
.custom-trust-logos img {
    display: block;
    flex: 0 0 auto;
    width: clamp(115px, 11vw, 175px);
    max-width: 175px;
    height: 66px;
    object-fit: contain;
}
.custom-trust-marquee:hover .custom-trust-logos {
    animation-play-state: paused;
}
@keyframes trustLogoScroll {
    from { transform: translateX(0); }
    to { transform: translateX(-100%); }
}
@media (prefers-reduced-motion: reduce) {
    .custom-trust-logos { animation: none; }
    .custom-trust-marquee { overflow-x: auto; }
}
@media (max-width: 760px) {
    .custom-travel-trust-section { margin: 38px auto 48px; padding: 0 14px; }
    .custom-travel-banner { min-height: 0; padding: 38px 16px 34px; border-radius: 15px; }
    .custom-travel-banner h2 { margin-bottom: 25px; }
    .custom-travel-search { min-height: 64px; border-width: 6px; gap: 7px; }
    .custom-travel-search .search-location-icon { margin-left: 8px; }
    .custom-travel-search select { font-size: 13px; padding: 0 3px; }
    .custom-travel-search button { min-width: 105px; height: 46px; padding: 0 10px; font-size: 13px; }
    .custom-travel-benefits { gap: 13px 20px; margin-bottom: 30px; font-size: 13px; }
    .custom-travel-contact { padding: 0 18px; font-size: 12px; }
    .custom-trust-heading { margin: 52px 0 25px; font-size: 17px; }
     .custom-trust-logos { gap: 24px; padding: 8px 12px; }
    .custom-trust-logos img { width: 125px; max-width: 125px; height: 55px; }
}
@media (max-width: 380px) {
    .custom-travel-search button { min-width: 92px; }
    .custom-travel-benefits { align-items: flex-start; flex-direction: column; width: max-content; }
}
</style>

<section class="custom-travel-trust-section" aria-label="Customize your Himachal travel package">
    <div class="custom-travel-banner">
        <h2>Customize Your Travel Package!</h2>
        <form class="custom-travel-search" action="custom-himachal-itinerary.php" method="get">
            <i class="fa-solid fa-location-crosshairs search-location-icon" aria-hidden="true"></i>
            <select name="location" aria-label="Select your location" required>
                <option value="" selected disabled>Select Your Location</option>
                <option value="Shimla">Shimla</option>
                <option value="Manali">Manali</option>
                <option value="Spiti">Spiti</option>
                <option value="Kinnaur">Kinnaur</option>
                <option value="Dharamshala">Dharamshala</option>
                <option value="Kullu">Kullu</option>
                <option value="Kasol">Kasol</option>
                <option value="Chitkul">Chitkul</option>
            </select>
            <button type="submit">Search Now</button>
        </form>
        <div class="custom-travel-benefits">
            <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Make Your Favourite Package</span>
            <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Easily Customize Tours</span>
            <span><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Enjoy Your Trip</span>
        </div>
        <a class="custom-travel-contact" href="contact.php">
            Meet Our Local Tour Guider! <strong>Contact Now ↗</strong>
        </a>
    </div>
    <h3 class="custom-trust-heading">Those Company You Can Easily Trust!</h3>
    <div class="custom-trust-marquee" aria-label="Trusted travel companies">
        <div class="custom-trust-logos">
<img src="data:image/webp;base64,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" alt="Traverse Travel Agency" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="TripZone Traveler.co" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="Borcelle Tour & Travel" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="GoTrip Global Agency" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="travel" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="G-F Global" loading="lazy" decoding="async">
        </div>
        <div class="custom-trust-logos" aria-hidden="true">
<img src="data:image/webp;base64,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" alt="Traverse Travel Agency" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="TripZone Traveler.co" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="Borcelle Tour & Travel" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,UklGRr4JAABXRUJQVlA4ILIJAACwMwCdASq5AFUAPjEWikOiISEUCjyYIAMEsoA8LfpPmbVT+k/gjiOyO9d/637Te0v+Wv8Z7gH6gf4D0bv0A9yHmA/Ub9WvZ4/Un3Gfjl7gH6o9YX6CP7Ael97H/7Y/uZ7TX/1zSDtN/vX40+d/4f8m/T/xl/dn/Ab9b+k+Rr7GfVPyI/qH7k/Cv+S8Kfe7/G+oR+Ofx7+f/kh+YfqAd3HSv/AfjN8AXqh8u/u/9k/b/+6ftV7C2ov6ffKv7p6m/5R/Xfy3/p3//+b/8P4V3zP/F+wJ/MP6n/rv7z+U/0pfv3+8/yf5O+3H83/tv+7/w/wD/yf+if6L+8fvH/kP//4ufSJJ+83nQbV5vd1A2/Kkydvd5vJckpQJJxuwOV4GbI+jXYzogSsRzQIHF1z3UFW+Zj4gMGMyLFQ0e7JVSNaYWl2XzaAF/FEC+qliwPwxv22UtBCRgwlcIANjV+L2HdciGXixHKg1rT6RqtIVjFNcUCe0rw4i0nlpdhZPDhnn6Pr6vKe/cg77yxjVL68iT47JfR4uBV3c2+G0Hp3c2bxzzoNq83uAAAD+/rQgAAvwZVP3hG9yzfzK1USwlAWH9t6QppdUXfYvwwTMP16v605S8XG/hAS+IPHfWreO8C48x+O/BkmFcdEMcfY643DhXYuodcoOJm4piZ0QAu3rIku85YbpA1gAPvG9YYJylE/140v3GY2Dk2j+s4c35Pnkl6w4ju1TbuDdRDjofEVZ/cks+SuHDXhGryqacdnOvP3GigqID78yzI2L8N4r7VRQCQeJdkG0FxmSKKXR+77oxI0QP3zNgRq3wkm99ZAWN5VKpMu2psocJ9u07/QIi7LOWvKuXNcc61kUxIpZZ8U5Tik5tlCQ/ixBZb40cHVQqyYr557R55F1kq/ko9EaHjUmxFoqroJXn+/WITcr3CfGEF+/ncxx4NefYsycm1CJcpnzrUgAYJ5xmevHNktvTiCun/1QZ4mPtAeSal+eCrKCUVScTmUbbTaQHsQa6S2/ZYIpn13BygpKaePTvTjo+xHyrKl8psw3VMmlDeYGq2OhspiI07fcdVs0tEjcEWArt/vySvLD279Gm8HAj027XY3/j23YBh6mr3LBAyWCGZ2JLX9hlm9+8C0sRAmWkvgGtkMLiYFQaC05CaO1QtKv6idhp5A6P6LXH2vpaWb10jfQkX6pwu9eEAJNGQJtysJH8EmhkfA7hTah+2yslRMtlX8jRy+45sgZcHy9rgMsuYU6jD/+V/cGjYNoj+2jU5DPGkWxMFNBiCXpDhjGndS8QOUKPWuke2H8+RdQTc01AQ91UqYFGjVjXEMVcX6T80bg/8dEKdNgJhCGMBm0LarBfHPapW+a7p8O1dKsYxvqyOKBgwQNfuoDgxZiYBnQiyI47SMdxQ5PT6BbNvC0sITrVDQ4j8D9l3IFPGBrTUyzW+6E5i9iig+OvVZ70qQZTm4ueLoUHvL/FuEQpPoHkcHICVFwhTJkETK2aK2ll8Dc0qgf4IGCKelxXVsiod7clKYZfwD/sxvDkmlvkyZgKUiqcmTd/9C0V+pSB174mjGz8MR3Kd/148t4iSjRPqgF/S7hgCDVMRffNHzGbmBTXUxbBKtjeJrjyojWdr1Tnhq0UjDruSZKflfhTwTg58Dqz9kB/u8vhONZooHu9wcH5mVRsa/8Sd2gZdhwzsxqaww23bxjzRtwFU1Af6v4fkg3Ne0mtY3/8ZHP71Svl7SwOkfQA9UXmwttAFNEMO6TypQCVyVeMjYyZ//Z0VosWkn3Ucgyqq3W21km/PMUpMunUhZZHgN54HiNzPQ+0stNaB4+k2dwIoLVkzsa5tU2LFQnsu8X3KrnD3IO0PI8XcArc6ZRfEBpxxKv9oayweqKU5JFQ2R2l095wq5hpd1n8Z2bZcOBu7qsL+BmAUj+0FkrcGZRKWXM0WupOIdiramo3Vz46KMogHJKPEB1BEhFhTsCs+tQKc+zYrBabBwGHaoaZoNVvAweGGmMfUYvnO4T9ipRjsvEySPB8hHOx1Y5kOya/dbHoObkzneJNdJ4xXKFxxQsBFO8rLTtkIEb6j3+bwAQeaaV4wMNcxBnhGuBO1mnieb3PKMhsRrpgBvJOBk/7vx6JfcQa+luJgsdxEBjWXg/RTnjS+NZY3inyaeBlj7VRjquu/24Av33FMpRHda2KIXukb9mmzdWDR8m9L/lUJ1yBsov8V/BDhLvtv/5RnIfe23cViFZnnWrFuUmX/MrLVuIks7kE8eoRtFIp8SAGINgqDfqRr8XO/PXyNCSw8ksSrUej+bAavMzWLH/tDs9zyEe6x6/KQ+CgdEhRHHjaNAulOeXE1OjGVEhlOt9RdKrRjAO2iE7iodf5NoJscCWAIJdyWe/pBF0dTG246UXvUk8cv3YulT4zwwNPJzCcgYR4ca6Zb7/xtCpBB7c1nO0HWOtp1g7NZ7/IUxtsngbaub7r+py5GnfiayTrYEWtFDBK8I3nbnPuZXJ4R5+AA25+XqIzoK/iwVnGMma9jrTOuXPYKwC+TPBGKHmHWP6VejP7jTmtUev/88zc43SOMaTzIO5hAoPL9tGefzT6sts/xdT36MFe+yMMlaE4/L2oe9U+ZjK41jxRKD1ofr3pPpLLgJrgjGaIlNiH98ZALcyKx+WNC2VaFcZQGnMdwOMGyHG+RrpW3/z6Sly9Jy3cEV7qZukFDjXacSsBFJImKrSEHAsYgryCvhE5GHmCxVGW6T62NxMJsm1Q8uoKy32PJvbUqyJdu59oN9Bf6eNRMf1vI1TP7n4tg14ltDz7IVTcZkJKAKpsAxcAV4TF51PvcVkwoE2aiGo8EZcFD6RSgLejakOUvHYeOTsTRl+0HDihP4a7/VW7uTTjNeSp4oq9M8e+yuxjU30DEDlhuzvrLFl8lJ5/7eBfx2/tlQ+M8/Xc0Eh3MThz4Nb9OMpF1ES/nOpTN4dVTBDbl9M5XzddTQVEiqyDBwKG5YKd3YDzX/wfOz6StTSIYrKQX0CqgioBDcq2qNOdQj0eAyPStjRyablIyaw567niJDbXa7jw/tSUTjD3k7BePx2cGZbwcbTifTvhkqDTtDsFOBHKaN5Tt+JsYfv3cmElPBwHriLrRoc+x1ioMnjDq1RD3Yzt4Sw/53iRpb65cu2MwNOfG6hmksHT6iAyKzcbtKCfh/FvIIyR8ri8Skr0POkYqhMWh/aDhA+qfdmpaHb2Ei6jTCgVErtdpBeQr5v9de9jQYybFkFm+aBNove38Z+d4+XFkj3is9A57V/lbGyoksjVP4bLf/xl2HdhOR6/wAAAAAA" alt="GoTrip Global Agency" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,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" alt="travel" loading="lazy" decoding="async">
            <img src="data:image/webp;base64,UklGRuQGAABXRUJQVlA4INgGAAAQJgCdASq0AFUAPjEYikOiIaETWiSQIAMEsoULW2k74DBQcY8c/2L7ne0B+IN5n5gP2q6kH0gfIB+r3WN+gB5ZP7afBv+z/7j+07qxHUDtX/unQZ+Gfab0m6t3M59U/w35Kfk98Nd4PAC/Gf49/g/yq4IMAH5r/G/8H+Z/9484b+q4yf/W/mB6sHIEfkD/r+eX/2/rf6ifnH/h+4t/N/5P/v/1z/6X9+///KyfsuRdVVVVVVVVVD3JAsKviQ86mikDRZdP/RKZSSvG5wTIZexCQvK0QV1JtX8bneoNytQWGZNa5ZWk6myel4kqLJ4bc0spG4pM3HUvW06U2oAOzh/9upxMyMGjreRF5/h9eakTlGGet+abFkfe6PbpdndFibJd34PdukGwYPvlV2/96sxXi8jRavSWJoAAAP7/2ZwAwTIjONqqqgxm0N/oM9QuIqcfKqOb1pInZm9o9z4IvRylRAD+PJpD4Ukf23auymGSpy6GpNi9JuZhA6UToGKIwRh0Zv70SG5xmzfvHSB77Rx9kol4ZPnlaP2FlS88kjo0pKhV76G18O1/OKXKvtU0zmmvH5s+Vc87g3aiFxskOJC+oDEHG1wKCuP4jwi+0J/+4KRnxlaK+vy+skDovmFpD/4c77PsxtCh8Ep739+F00rLhZp3+zd9jGiXbruDk6K8fwFov2yZLLSG/GFv4sAAx9/4kCBMO3373NnQc14z8uzZKryRj2VAklYOrAMBl6+Oq0y3rt4/u1+JANVruiQIhe4x7T62w9ALDVDr9c3v5sL6aqQ9fEkoN064b7wZ8nzpnuf4JeNI3Yqex0PnLn5+mTS8DMgHXkBxkPIlgOG2g2vxL/T3/taeoqj4gf1IpQ+8e2XS7eP//jFgYbdSFPl8UjeusuxFR+P/809iVL0v4DIRWv70EJ7yBouJkIBipfbGXUj1SkSCyfHJXEcwJkVxRZMWXonjgOohFkRiBpLvb7DF7uf93J43tyxGpiuzcaP+09pbKDieJ7wqFucYz7U7gZ/wWZ8/fU82WV1LAfKM/gT/b+lx7dHoErqF7IVnOYR1Hr0QDU//y5eK/J+zdUxJs/qpzL7hdArovcCd0UDAAlBWl2sK0quSi39klM9b3AsHFZx0CRdiu9zdXl+0gF4gL//mk4aNgWUbOtLwox2o83rigl+eHEJjDlZ5u/vwUYSeInZCwNbYpvDKC72SpJlp4TnhIPwaB9y0oLQwI2uDRGEtFK6d3TkX5iFEzEqShrPArgd+EHFaAxUkNr23mzTKOHqTkv+goD+NrkuU7Z9ocE3Am/TjgCPhCvpYH57bK/iX4PMg4xnUyatPpzEGKj7/MurE+b+MTorfXdrSFDgAhfa/N/M9JHdrbtunf9ZRjRuVOpIWDC2L8vdO0IIDoDa+4xrNFulnS7sgX7x00jlXZxvcXasQF8BZ0Jj7V5hjHySBAZhEKcSLFAndj43v580zVXPW07BX+ToB+96vVYy60AJ6WEk/mk7Q+5Zy+cSxg2ooW08vV//9b768oMd9M/GFybj7vXr/HTn7dGUXVuMwWlOV3EmZ9L9jnYdg5PCm5WVjqlUIW4EpmSg77XX/fXNui9waWGKA1wQyFr8GUE/6sMI40zBkYLsoXzhcV0Zbj8r3yNidU0PDWZUe6iLe+ustYoFwJJX7UbGrvFkeSOWs7JurpatrLsRAQ1u2EEYA594d8j6J2SDrmQ5+aXEGEJLW1KjMavVLOnzWPiJCKl/EKT85RP4/LaRgSZck+YbSPhFoem/DFuXSsM2Jn0cGz2gFR/+w29p9GiFbzfEHXmPkQIO4Df7ZyerFvONDP9b9kO70t/2ezp/vhSR5NgI0l1+YQ7+rOWLjz1Jx1v/pZY05PVRoabxnHoEOA6XM9YNzC30aHhHlksnMyf53Sc2iiebMiTetgN/IBfhzTNTli1fmegi+OctoP7X9GAqr+tkr23Chidt85kClOYoYtSCNMqc1cjq4IL2XW7tnoRd0JOi2ZoXYoa5dsmiJgeLy9pTpUjIP8FPsoh4H1NRC8f8syJeV0u6BPAF3/r0t3LgrS35X6zsq+ZPVRwxZceH9ZtIHPkgP9MF77AXy3cDIun2aBzxlotJ0oSdtb/xWxzUzHyKrOIuTIhgu2z8ICMpIC3SjpdIDj0GTv/RZHLYF0dPiwDMK0yNSChLE3SVvNefgoEYZI4AvW0iXWMycId9d0pdGXf5VKAYwbxEMlLxASkvriBBvrycSj/v37HQkgwSpMJpcvO2bD2nXpZ81NjsONP1FV+EA8FkGagmXbsUO+1ZIi//r5NuqLq4BNXD5G6xSomEfaz5PuHgyZsAAAAA=" alt="G-F Global" loading="lazy" decoding="async">
        </div>
    </div>
</section>

<?php

// Latest Travel Guides homepage carousel
$homeBlogPosts = hs_published_blogs_v1();
if (!is_array($homeBlogPosts)) {
    $homeBlogPosts = [];
}

usort($homeBlogPosts, static function ($a, $b): int {
    $dateA = strtotime((string)($a['date'] ?? $a['published_at'] ?? '')) ?: 0;
    $dateB = strtotime((string)($b['date'] ?? $b['published_at'] ?? '')) ?: 0;
    return $dateB <=> $dateA;
});
$homeBlogPosts = array_slice($homeBlogPosts, 0, 8);

$homeSiteBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($homeSiteBase === '.' || $homeSiteBase === '/') {
    $homeSiteBase = '';
}
?>
<link rel="stylesheet" href="<?php echo hs_e(($homeSiteBase ?: '') . '/assets/css/blog-preview-home.css?v=20261202-3'); ?>">

<section class="section blog-preview-section">
    <div class="container">
        <div class="section-title">
            <h2>Latest <span class="gradient-text">Travel Guides</span></h2>
            <p>Helpful stories and travel advice for planning Himachal.</p>
        </div>

        <?php if ($homeBlogPosts): ?>
        <div class="blog-preview-carousel" data-blog-preview>
            <button class="blog-preview-arrow blog-preview-prev" type="button" aria-label="Previous guides" data-blog-prev>
                <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
            </button>
            <div class="blog-preview-track" data-blog-track>
                <?php foreach ($homeBlogPosts as $blogPost): ?>
                    <?php
                    if (!is_array($blogPost)) continue;
                    $blogTitle = (string)($blogPost['title'] ?? 'Himachal Travel Guide');
                    $blogSlug = (string)($blogPost['slug'] ?? '');
                    $blogCategory = (string)($blogPost['category'] ?? ($blogPost['categories'][0] ?? 'Travel Guide'));
                    $blogDateRaw = (string)($blogPost['date'] ?? $blogPost['published_at'] ?? '');
                    $blogDateTimestamp = strtotime($blogDateRaw);
                    $blogDate = $blogDateTimestamp ? date('F j, Y', $blogDateTimestamp) : $blogDateRaw;
                    $blogExcerpt = (string)($blogPost['excerpt'] ?? $blogPost['description'] ?? '');
                    if (function_exists('hs_blog_excerpt_v1')) {
                        $blogExcerpt = (string)hs_blog_excerpt_v1($blogPost);
                    }
                    $blogImageRaw = (string)($blogPost['featured_image'] ?? $blogPost['image'] ?? $blogPost['thumbnail'] ?? '');
                    $blogImage = function_exists('hs_local_media_url_v1') ? (string)hs_local_media_url_v1($blogImageRaw) : $blogImageRaw;
                    $blogImage = trim($blogImage);
                    if ($blogImage !== '' && !preg_match('~^(https?:)?//|^data:~i', $blogImage)) {
                        if ($homeSiteBase !== '' && strpos($blogImage, $homeSiteBase . '/') === 0) {
                            // Already includes the local project base path.
                        } else {
                            $blogImage = ($homeSiteBase ?: '') . '/' . ltrim($blogImage, '/');
                        }
                    }
                    $blogArticleUrl = ($homeSiteBase ?: '') . '/blog/' . rawurlencode($blogSlug) . '/';
                    if ($blogSlug === '') {
                        $blogArticleUrl = ($homeSiteBase ?: '') . '/blog.php';
                    }
                    $blogAlt = (string)($blogPost['featured_image_alt'] ?? $blogPost['image_alt'] ?? $blogTitle);
                    ?>
                    <article class="blog-preview-card">
                        <a class="blog-preview-image-link" href="<?php echo hs_e($blogArticleUrl); ?>">
                            <?php if ($blogImage !== ''): ?>
                            <img class="blog-preview-image" src="<?php echo hs_e($blogImage); ?>" alt="<?php echo hs_e($blogAlt); ?>" loading="lazy">
                            <?php else: ?>
                            <span class="blog-preview-image blog-preview-image-placeholder" aria-hidden="true"><i class="fa-solid fa-mountain-sun"></i></span>
                            <?php endif; ?>
                        </a>
                        <div class="blog-preview-card-content">
                            <div class="blog-preview-category"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> <?php echo hs_e($blogCategory); ?></div>
                            <h3><a href="<?php echo hs_e($blogArticleUrl); ?>"><?php echo hs_e($blogTitle); ?></a></h3>
                            <?php if ($blogDate !== ''): ?>
                            <p class="blog-preview-date"><i class="fa-regular fa-calendar-days" aria-hidden="true"></i> <?php echo hs_e($blogDate); ?></p>
                            <?php endif; ?>
                            <?php if ($blogExcerpt !== ''): ?>
                            <p class="blog-preview-excerpt"><?php echo hs_e($blogExcerpt); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <button class="blog-preview-arrow blog-preview-next" type="button" aria-label="Next guides" data-blog-next>
                <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
            </button>
            <div class="blog-preview-pagination" data-blog-dots></div>
        </div>
        <?php else: ?>
        <div class="blog-preview-empty">Travel guides will appear here when published.</div>
        <?php endif; ?>
        <div class="blog-preview-more"><a href="<?php echo hs_e(($homeSiteBase ?: '') . '/blog.php'); ?>">View All Travel Guides <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
    </div>
</section>

<script>
(function () {
    var AUTOPLAY_DELAY = 4500;

    function initBlogPreview() {
        document.querySelectorAll('[data-blog-preview]').forEach(function (carousel) {
            if (carousel.dataset.initialized === '1') return;
            carousel.dataset.initialized = '1';

            var track = carousel.querySelector('[data-blog-track]');
            var cards = Array.prototype.slice.call(carousel.querySelectorAll('.blog-preview-card'));
            var prev = carousel.querySelector('[data-blog-prev]');
            var next = carousel.querySelector('[data-blog-next]');
            var dotsWrap = carousel.querySelector('[data-blog-dots]');
            if (!track || !cards.length || !dotsWrap) return;

            var page = 0;
            var dots = [];
            var autoplayTimer = null;
            var isPaused = false;
            var userInteracting = false;
            var reducedMotion = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            function perPage() {
                if (window.innerWidth <= 600) return 1;
                if (window.innerWidth <= 900) return 2;
                if (window.innerWidth <= 1200) return 3;
                return 4;
            }

            function pages() {
                return Math.max(1, Math.ceil(cards.length / perPage()));
            }

            function updateButtons() {
                if (prev) prev.disabled = pages() <= 1;
                if (next) next.disabled = pages() <= 1;
                dots.forEach(function (dot, i) {
                    dot.classList.toggle('is-active', i === page);
                    dot.setAttribute('aria-current', i === page ? 'true' : 'false');
                });
            }

            function goTo(target, smooth) {
                var count = pages();
                page = ((target % count) + count) % count;
                var card = cards[page * perPage()];
                if (card) {
                    track.scrollTo({
                        left: card.offsetLeft - track.offsetLeft,
                        behavior: (smooth === false || reducedMotion) ? 'auto' : 'smooth'
                    });
                }
                updateButtons();
            }

            function stopAutoplay() {
                if (autoplayTimer !== null) {
                    window.clearInterval(autoplayTimer);
                    autoplayTimer = null;
                }
            }

            function startAutoplay() {
                stopAutoplay();
                if (reducedMotion || pages() <= 1 || isPaused || userInteracting ||
                    document.visibilityState === 'hidden') return;

                autoplayTimer = window.setInterval(function () {
                    goTo(page + 1, true);
                }, AUTOPLAY_DELAY);
            }

            function buildDots() {
                dotsWrap.innerHTML = '';
                dots = [];
                for (var i = 0; i < pages(); i++) {
                    (function (index) {
                        var dot = document.createElement('button');
                        dot.type = 'button';
                        dot.className = 'blog-preview-dot';
                        dot.setAttribute('aria-label', 'Go to guide page ' + (index + 1));
                        dot.addEventListener('click', function () {
                            goTo(index, true);
                            startAutoplay();
                        });
                        dotsWrap.appendChild(dot);
                        dots.push(dot);
                    })(i);
                }
            }

            if (prev) prev.addEventListener('click', function () {
                goTo(page - 1, true);
                startAutoplay();
            });
            if (next) next.addEventListener('click', function () {
                goTo(page + 1, true);
                startAutoplay();
            });

            carousel.addEventListener('mouseenter', function () {
                isPaused = true;
                stopAutoplay();
            });
            carousel.addEventListener('mouseleave', function () {
                isPaused = false;
                startAutoplay();
            });
            carousel.addEventListener('focusin', function () {
                isPaused = true;
                stopAutoplay();
            });
            carousel.addEventListener('focusout', function (event) {
                if (!carousel.contains(event.relatedTarget)) {
                    isPaused = false;
                    startAutoplay();
                }
            });

            track.addEventListener('touchstart', function () {
                userInteracting = true;
                stopAutoplay();
            }, {passive: true});
            track.addEventListener('touchend', function () {
                window.setTimeout(function () {
                    userInteracting = false;
                    startAutoplay();
                }, 2500);
            }, {passive: true});

            document.addEventListener('visibilitychange', function () {
                if (document.visibilityState === 'hidden') stopAutoplay();
                else startAutoplay();
            });

            var resizeTimer;
            window.addEventListener('resize', function () {
                window.clearTimeout(resizeTimer);
                resizeTimer = window.setTimeout(function () {
                    page = Math.min(page, pages() - 1);
                    buildDots();
                    goTo(page, false);
                    startAutoplay();
                }, 120);
            });

            buildDots();
            goTo(0, false);
            startAutoplay();
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBlogPreview);
    } else {
        initBlogPreview();
    }
})();
</script>
