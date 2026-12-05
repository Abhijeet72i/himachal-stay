<?php
declare(strict_types=1);
require_once __DIR__ . '/app/hotel-catalog-v1.php';
$pageTitle = 'Hotel Booking in Himachal Pradesh | Himachal Stay';
$activePage = 'hotels';
$catalog = hs_hotel_catalog_v1();
$destination = trim((string)($_GET['destination'] ?? ''));
$checkIn = trim((string)($_GET['check_in'] ?? ''));
$checkOut = trim((string)($_GET['check_out'] ?? ''));
$guests = max(1, min(20, (int)($_GET['guests'] ?? 2)));
$destinations = array_values(array_unique(array_column($catalog, 'destination')));
sort($destinations);
$results = array_filter($catalog, static fn(array $hotel): bool => $destination === '' || strcasecmp($hotel['destination'], $destination) === 0);
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="/assets/css/hotel-landing-v1.css?v=20260705-01">
<link rel="stylesheet" href="/assets/css/hotel-gofly-v2.css?v=20260705-01">
<section class="hotel-hero"><div class="hotel-hero-copy"><span>HIMACHAL STAY HOTELS</span><h1>Wake up closer to the mountains.</h1><p>Find trusted partner stays and let our local team confirm availability, seasonal pricing, rooms and transfers.</p><a class="hotel-primary" href="#hotelSearch">Find your stay</a></div></section>
<section class="hotel-search-card" id="hotelSearch">
<form method="get" action="/hotel/" data-hotel-search-v2>
<label>Destination<select name="destination"><option value="">All Himachal</option><?php foreach($destinations as $item):?><option value="<?=htmlspecialchars($item)?>" <?=$destination===$item?'selected':''?>><?=htmlspecialchars($item)?></option><?php endforeach;?></select></label>
<label>Check-in<input type="date" name="check_in" value="<?=htmlspecialchars($checkIn)?>" required></label>
<label>Check-out<input type="date" name="check_out" value="<?=htmlspecialchars($checkOut)?>" required></label>
<label>Guests<input type="number" name="guests" min="1" max="20" value="<?=$guests?>"></label>
<button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search stays</button>
</form>
</section>
<section class="hotel-section hotel-results" id="hotelRooms">
<div class="hotel-heading"><div><span class="hotel-kicker"><?=$destination ? 'SEARCH RESULTS' : 'LUXURY LIVING SPACES'?></span><h2><?=$destination ? 'Hotels in '.htmlspecialchars($destination) : 'Popular Himachal stays'?></h2><p class="hotel-result-count"><?=count($results)?> stay<?=count($results)===1?'':'s'?> found<?=($checkIn&&$checkOut)?' for your selected dates':''?>.</p></div><p>Seasonal starting estimates per room/night. Final availability and price are confirmed before payment.</p></div>
<?php if($destination):?><a class="hotel-clear" href="/hotel/">× Clear search</a><?php endif;?>
<div class="hotel-cards">
<?php foreach($results as $hotel): $query=http_build_query(array_filter(['check_in'=>$checkIn,'check_out'=>$checkOut,'guests'=>$guests])); ?>
<article class="hotel-card"><a class="hotel-card-media" href="/hotel/<?=rawurlencode($hotel['slug'])?>/<?=$query?'?'.$query:''?>"><img src="<?=htmlspecialchars($hotel['image'])?>" alt="<?=htmlspecialchars($hotel['name'])?>"><span class="hotel-offer"><?=htmlspecialchars($hotel['offer'])?></span></a><div class="hotel-card-body"><div class="hotel-rate"><span><strong>₹<?=number_format($hotel['rate'])?></strong><small> /night</small></span><span class="hotel-rating">★★★★★</span></div><h3><a href="/hotel/<?=rawurlencode($hotel['slug'])?>/<?=$query?'?'.$query:''?>"><?=htmlspecialchars($hotel['name'])?></a></h3><p class="hotel-location"><i class="fa-solid fa-location-dot"></i> <?=htmlspecialchars($hotel['location'])?></p><div class="hotel-facts"><span><i class="fa-solid fa-user-group"></i> Up to <?=$hotel['guests']?></span><span><i class="fa-solid fa-bed"></i> <?=$hotel['beds']?> beds</span><span><?=htmlspecialchars($hotel['type'])?></span></div><div class="hotel-card-actions"><a href="/hotel/<?=rawurlencode($hotel['slug'])?>/<?=$query?'?'.$query:''?>">View hotel</a><button type="button" data-hotel-book data-hotel="<?=htmlspecialchars($hotel['name'],ENT_QUOTES)?>" data-rate="<?=$hotel['rate']?>" data-destination="<?=htmlspecialchars($hotel['destination'],ENT_QUOTES)?>">Check availability</button></div></div></article>
<?php endforeach;?>
</div>
<?php if(!$results):?><div class="hotel-empty hotel-empty-visible"><h3>No listed stay matched this destination.</h3><p>Try All Himachal or WhatsApp us for a hand-picked partner property.</p><a href="https://wa.me/919816075319">Ask on WhatsApp</a></div><?php endif;?>
</section>
<section class="hotel-expect"><div class="hotel-section"><div class="hotel-heading"><div><span class="hotel-kicker">WHY BOOK WITH US</span><h2>Local support from search to check-out.</h2></div></div><div class="hotel-amenities"><?php foreach([['fa-badge-check','Verified assistance','Availability is manually confirmed before payment.'],['fa-car','Taxi add-on','Add transfers and sightseeing to the same request.'],['fa-headset','Local support','Call or WhatsApp throughout your Himachal trip.']] as $item):?><article><i class="fa-solid <?=$item[0]?>"></i><div><h3><?=$item[1]?></h3><p><?=$item[2]?></p></div></article><?php endforeach;?></div></div></section>
<div class="hotel-modal" data-hotel-modal aria-hidden="true"><section class="hotel-modal-card"><button class="hotel-modal-close" type="button" data-hotel-close>×</button><span class="hotel-kicker">BOOKING REQUEST</span><h2 data-hotel-modal-title>Check hotel availability</h2><p data-hotel-summary></p><form data-hotel-booking-form><input type="hidden" name="hotel"><input type="hidden" name="nightly_rate"><input type="hidden" name="destination"><div class="hotel-form-row"><label>Your name<input name="name" required></label><label>Phone / WhatsApp<input name="phone" required></label></div><label>Email<input type="email" name="email"></label><div class="hotel-form-row"><label>Check-in<input type="date" name="check_in" value="<?=htmlspecialchars($checkIn)?>" required></label><label>Check-out<input type="date" name="check_out" value="<?=htmlspecialchars($checkOut)?>" required></label></div><div class="hotel-form-row"><label>Guests<input type="number" name="guests" min="1" max="30" value="<?=$guests?>"></label><label>Rooms<input type="number" name="rooms" min="1" max="10" value="1"></label></div><label>Preferences<textarea name="message" rows="3" placeholder="Children, room view, meals, taxi or pickup requirements…"></textarea></label><label hidden>Website<input name="website" tabindex="-1"></label><button type="submit">Send hotel booking request</button><p class="hotel-status" data-hotel-status></p></form></section></div>
<script src="/assets/js/hotel-landing-v2.js?v=20260705-01"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
