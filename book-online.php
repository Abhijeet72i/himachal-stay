<?php
declare(strict_types=1);
require_once __DIR__ . '/app/bootstrap.php';
$service = strtolower((string)($_GET['service'] ?? 'hotel'));
if (!in_array($service, ['hotel','taxi','rental'], true)) {
    $service = 'hotel';
}
$titles = ['hotel'=>'Book a Hotel','taxi'=>'Book a Taxi','rental'=>'Rent Travel Accessories'];
$serviceValues = ['hotel'=>'Hotels','taxi'=>'Taxi','rental'=>'Rental accessories'];
$pageTitle = $titles[$service] . ' | Himachal Stay';
$activePage = '';
$rentalItems = $service === 'rental' ? hs_db()->query('SELECT name FROM rental_items WHERE active=1 ORDER BY name')->fetchAll(PDO::FETCH_COLUMN) : [];
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="assets/css/book-online.css?v=20260703-01">
<section class="online-booking-hero">
    <div class="container">
        <span>Secure online request</span>
        <h1><?= hs_e($titles[$service]) ?></h1>
        <p>Send your requirements to Himachal Stay. Our team will verify availability and contact you with the final price.</p>
    </div>
</section>
<section class="online-booking-section">
    <div class="container online-booking-layout">
        <aside>
            <h2>Choose a service</h2>
            <a class="<?= $service==='hotel'?'active':'' ?>" href="?service=hotel"><i class="fa-solid fa-hotel"></i><span><strong>Hotel booking</strong><small>Rooms and stays</small></span></a>
            <a class="<?= $service==='taxi'?'active':'' ?>" href="?service=taxi"><i class="fa-solid fa-taxi"></i><span><strong>Taxi booking</strong><small>Pickup and tours</small></span></a>
            <a class="<?= $service==='rental'?'active':'' ?>" href="?service=rental"><i class="fa-solid fa-person-hiking"></i><span><strong>Rent accessories</strong><small>Outdoor equipment</small></span></a>
            <div><i class="fa-solid fa-shield-halved"></i><p>Your request is stored securely and visible only inside the private admin panel.</p></div>
        </aside>
        <div class="online-booking-card">
            <div class="online-booking-heading"><span>01</span><div><h2>Your booking request</h2><p>Fields marked with * are required.</p></div></div>
            <form id="onlineServiceForm">
                <input type="hidden" name="source" value="<?= hs_e($service) ?>-booking-page">
                <input type="hidden" name="service" value="<?= hs_e($serviceValues[$service]) ?>">
                <input class="booking-trap" name="website" tabindex="-1" autocomplete="off">
                <div class="online-form-row"><label>Full name *<input name="name" required autocomplete="name"></label><label>Phone number *<input name="phone" required autocomplete="tel"></label></div>
                <label>Email address<input type="email" name="email" autocomplete="email"></label>

                <?php if ($service === 'hotel'): ?>
                    <label>Destination / hotel location *<select name="destination" required><option value="">Select destination</option><option>Shimla</option><option>Manali</option><option>Dharamshala</option><option>Spiti</option><option>Kinnaur</option><option>Dalhousie</option></select></label>
                    <div class="online-form-row"><label>Check-in *<input type="date" name="travel_date" required></label><label>Check-out *<input type="date" name="check_out" required></label></div>
                    <div class="online-form-row"><label>Guests *<input type="number" name="guests" min="1" value="2" required></label><label>Rooms *<input type="number" name="rooms" min="1" value="1" required></label></div>
                    <label>Room preference<select name="room_preference"><option>Standard</option><option>Deluxe</option><option>Family room</option><option>Luxury</option><option>Price on request</option></select></label>
                <?php elseif ($service === 'taxi'): ?>
                    <div class="online-form-row"><label>Pickup location *<input name="pickup" required></label><label>Drop location *<input name="dropoff" required></label></div>
                    <div class="online-form-row"><label>Pickup date *<input type="date" name="travel_date" required></label><label>Pickup time<input type="time" name="pickup_time"></label></div>
                    <div class="online-form-row"><label>Taxi type *<select name="taxi_type" required><option>Sedan</option><option>Ertiga</option><option>Innova</option><option>Tempo Traveller</option></select></label><label>Passengers *<input type="number" name="passengers" min="1" value="2" required></label></div>
                    <label>Trip type<select name="trip_type"><option>One way</option><option>Round trip</option><option>Local sightseeing</option><option>Multi-day tour</option><option>Airport / railway pickup</option></select></label>
                <?php else: ?>
                    <label>Accessory *<select name="rental_item" required><?php foreach($rentalItems as $item): ?><option><?= hs_e($item) ?></option><?php endforeach; ?></select></label>
                    <div class="online-form-row"><label>Quantity *<input type="number" name="quantity" min="1" value="1" required></label><label>Pickup location<input name="pickup_location" placeholder="Shimla / Manali"></label></div>
                    <div class="online-form-row"><label>Rent from *<input type="date" name="travel_date" required></label><label>Return date *<input type="date" name="return_date" required></label></div>
                <?php endif; ?>

                <label>Message / special request<textarea name="message" rows="4" placeholder="Tell us anything else that will help us prepare your booking."></textarea></label>
                <label class="online-consent"><input type="checkbox" required><span>I agree to be contacted about this booking request.</span></label>
                <div class="online-form-status" aria-live="polite"></div>
                <button type="submit">Submit booking request <i class="fa-solid fa-arrow-right"></i></button>
            </form>
        </div>
    </div>
</section>
<script src="assets/js/service-booking.js?v=20260703-01"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
