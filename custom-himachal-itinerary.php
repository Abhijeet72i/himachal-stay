<?php
declare(strict_types=1);
$pageTitle = 'Free Custom Himachal Itinerary Generator | Himachal Stay';
$activePage = 'tours';
require __DIR__ . '/includes/header.php';
$defaultDate = (new DateTimeImmutable('+7 days'))->format('Y-m-d');
$places = ['Kufri','Mall Road','Narkanda','Solang Valley','Atal Tunnel','Sissu','Kasol & Manikaran','McLeod Ganj','Bhagsu Waterfall','Triund Trail','Khajjiar','Chitkul','Kalpa','Sangla','Kaza','Key Monastery','Chandratal Lake'];
?>
<link rel="stylesheet" href="assets/css/itinerary-generator.css?v=20260704-01">
<link rel="stylesheet" href="assets/css/itinerary-gofly-v2.css?v=20260714-01">
<link rel="stylesheet" href="assets/css/itinerary-complete-v10.css?v=20260714-01">
<link rel="stylesheet" href="assets/css/itinerary-advanced-v4.css?v=20260714-01">
<link rel="stylesheet" href="assets/css/itinerary-modal-fix-v7.css?v=20260714-01">

<section class="itinerary-hero">
    <div class="container">
        <span class="itinerary-kicker"><i class="fa-solid fa-wand-magic-sparkles"></i> Free smart Himachal trip planner</span>
        <h1>Make Your Custom <em>Himachal Itinerary</em></h1>
        <p>Plan around your dates, weekends, holidays and budget. Choose the places you want to visit, avoid the places you do not, and receive a practical day-by-day route with an estimated price.</p>
        <div class="itinerary-trust"><span><i class="fa-solid fa-circle-check"></i> No login required</span><span><i class="fa-solid fa-indian-rupee-sign"></i> Prices in INR</span><span><i class="fa-solid fa-route"></i> Based on our Himachal routes</span></div>
    </div>
</section>

<section class="itinerary-tool-section">
    <div class="container">
        <div class="itinerary-tool">
            <form id="itineraryGeneratorForm" class="itinerary-form">
                <div class="tool-heading"><span>01</span><div><h2>Tell us about your trip</h2><p>Fine-tune every part of your Himachal plan.</p></div></div>

                <fieldset>
                    <legend>Where would you like to go? <b>*</b></legend>
                    <div class="destination-picks">
                        <?php foreach(['Shimla','Manali','Dharamshala','Dalhousie','Kinnaur','Spiti'] as $index=>$destination): ?>
                        <label><input type="checkbox" name="destination" value="<?=$destination?>" <?=$index<2?'checked':''?>><span><i class="fa-solid fa-location-dot"></i><?=$destination?></span></label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>

                <div class="generator-row">
                    <label>Starting date <b>*</b><span class="field-help" title="Dates are used to identify weekends, fixed national holidays and seasonal route notes.">?</span><input type="date" name="start_date" value="<?=$defaultDate?>" required></label>
                    <label>Duration <b>*</b><span class="input-suffix"><input type="number" name="duration" min="1" max="21" value="6" required><em>days</em></span></label>
                </div>
                <div class="generator-row three">
                    <label>Starting city<input name="origin" value="Chandigarh" placeholder="Delhi / Chandigarh"></label>
                    <label>Adults<input type="number" name="adults" min="1" max="20" value="2"></label>
                    <label>Children<input type="number" name="children" min="0" max="20" value="0"></label>
                </div>

                <details class="advanced-settings" open>
                    <summary><span><i class="fa-solid fa-sliders"></i></span><div><strong>Advanced preferences</strong><small>Shape the route, pace, stay and budget</small></div><i class="fa-solid fa-chevron-down"></i></summary>
                    <div class="advanced-content">
                        <div class="generator-row">
                            <label>Travel style<select name="travel_style"><option>Family-friendly</option><option>Budget</option><option>Adventure</option><option>Cultural</option><option>Relaxation</option><option>Luxury</option><option>Nature & outdoors</option><option>Honeymoon</option><option>Solo travel</option></select></label>
                            <label>Travel pace<select name="pace"><option>Relaxed</option><option selected>Moderate</option><option>Fast-paced</option></select></label>
                        </div>

                        <fieldset><legend>What interests you?</legend><div class="interest-picks">
                            <?php foreach(['Nature','Adventure','Photography','Culture','Local cuisine','Markets','Hiking','Spiritual','History','Cafes','Camping','Relaxation'] as $interest): ?>
                            <label><input type="checkbox" name="interests" value="<?=$interest?>"><span><?=$interest?></span></label>
                            <?php endforeach; ?>
                        </div></fieldset>

                        <div class="generator-row">
                            <label>Daily budget per person <span class="input-prefix"><i>₹</i><input type="number" name="daily_budget" min="0" step="500" placeholder="e.g. 3500"></span></label>
                            <label>Accommodation<select name="accommodation"><option>Budget hotel</option><option selected>Comfort hotel</option><option>Luxury hotel</option><option>Homestay</option><option>Hostel</option><option>Camping</option></select></label>
                        </div>

                        <label class="transport-toggle"><span><strong>Include private transportation</strong><small>Add a vehicle estimate for the planned route</small></span><input type="checkbox" name="include_transport" checked><i></i></label>

                        <fieldset><legend>Must-visit places</legend><p class="legend-note">We prioritise these places in your route.</p><div class="place-picks" data-place-group="include">
                            <?php foreach($places as $place):?><label><input type="checkbox" name="include_places" value="<?=htmlspecialchars($place)?>"><span><i class="fa-solid fa-plus"></i><?=htmlspecialchars($place)?></span></label><?php endforeach;?>
                        </div></fieldset>
                        <fieldset><legend>Places to avoid</legend><p class="legend-note">These places will be removed from your suggested plan.</p><div class="place-picks avoid" data-place-group="avoid">
                            <?php foreach($places as $place):?><label><input type="checkbox" name="avoid_places" value="<?=htmlspecialchars($place)?>"><span><i class="fa-solid fa-xmark"></i><?=htmlspecialchars($place)?></span></label><?php endforeach;?>
                        </div></fieldset>
                        <label>Special requirements<textarea name="special_requirements" rows="4" placeholder="Senior citizens, wheelchair access, food preferences, honeymoon setup, snow activities, pickup details…"></textarea></label>
                    </div>
                </details>

                <div class="smart-settings"><div><i class="fa-solid fa-calendar-check"></i><span><strong>Date-aware planning</strong><small>Weekends, fixed holidays and seasonal notes</small></span></div><div><i class="fa-solid fa-shield-heart"></i><span><strong>Local route intelligence</strong><small>Built from Himachal Stay tours and destinations</small></span></div></div>
                <button class="generate-itinerary" type="submit"><i class="fa-solid fa-wand-magic-sparkles"></i><span>Generate my itinerary</span></button>
                <p class="generator-form-error" aria-live="polite"></p>
            </form>

            <section class="itinerary-result" id="itineraryResult" aria-live="polite">
                <div class="itinerary-empty">
                    <span><i class="fa-solid fa-mountain-sun"></i></span>
                    <h2>Your Himachal plan will appear here</h2>
                    <p>Choose your dates, destinations, pace and budget, then generate a complete route instantly.</p>
                    <div><i class="fa-solid fa-sparkles"></i> Smart suggestions · Day-wise plan · Price estimate</div>
                </div>
            </section>
        </div>
    </div>
</section>

<section class="itinerary-how">
    <div class="container">
        <div class="section-heading"><span>Plan in seconds</span><h2>From an idea to a practical Himachal route</h2><p>No account, complicated spreadsheet or endless tabs.</p></div>
        <div class="how-grid">
            <article><span>01</span><i class="fa-solid fa-map-location-dot"></i><h3>Choose your trip</h3><p>Select destinations, dates, travellers, interests and places you want—or do not want—to visit.</p></article>
            <article><span>02</span><i class="fa-solid fa-wand-magic-sparkles"></i><h3>Generate your plan</h3><p>Our smart planner creates a date-aware day-by-day route and INR price estimate using our website data.</p></article>
            <article><span>03</span><i class="fa-solid fa-route"></i><h3>Refine or book</h3><p>Email the plan to yourself or send it to Himachal Stay for availability checks and a confirmed quotation.</p></article>
        </div>
    </div>
</section>

<section class="itinerary-benefits">
    <div class="container benefits-grid">
        <div><span>Built for real Himachal travel</span><h2>A useful starting point, shaped around your journey</h2><p>The generator balances scenic routes, transfer time, pace, stays and likely seasonal conditions. It also flags weekends and fixed national holidays so you can start early and leave room for mountain traffic.</p><ul><li><i class="fa-solid fa-check"></i> Shimla, Manali, Dharamshala, Dalhousie, Kinnaur and Spiti</li><li><i class="fa-solid fa-check"></i> Budget, comfort, luxury, homestay, hostel and camping choices</li><li><i class="fa-solid fa-check"></i> Family, honeymoon, adventure, culture and relaxed routes</li></ul></div>
        <aside><strong>Why the price is an estimate</strong><p>Hotels, vehicles and high-altitude routes change with season and availability. Your generated price gives you a planning range; our team confirms the final quotation before booking.</p><a href="tel:+919816075319"><i class="fa-solid fa-phone"></i> Speak to a trip planner</a></aside>
    </div>
</section>

<section class="itinerary-faq">
    <div class="container">
        <div class="section-heading"><span>Frequently asked questions</span><h2>Custom Himachal itinerary FAQs</h2></div>
        <div class="faq-grid">
            <details open><summary>Is the custom itinerary generator free?<i class="fa-solid fa-plus"></i></summary><p>Yes. You can generate plans without creating an account. You only share contact details if you choose to email the plan or request a booking quotation.</p></details>
            <details><summary>How is the estimated price calculated?<i class="fa-solid fa-plus"></i></summary><p>The estimate considers trip length, travellers, rooms, accommodation type, meal and activity allowances, and optional private transport. It uses benchmark rates from Himachal Stay’s website packages.</p></details>
            <details><summary>Does it plan around weekends and holidays?<i class="fa-solid fa-plus"></i></summary><p>Yes. Each generated day uses your real travel date and flags weekends and fixed national holidays. It also adds seasonal guidance for snow, monsoon and high-altitude routes.</p></details>
            <details><summary>Can I choose places to include or avoid?<i class="fa-solid fa-plus"></i></summary><p>Yes. Select must-visit places to prioritise them and mark places to avoid so they are excluded from the suggested route.</p></details>
            <details><summary>Is the generated itinerary a confirmed booking?<i class="fa-solid fa-plus"></i></summary><p>No. It is a personalised planning suggestion. Use “Send enquiry or book” so our team can verify hotels, roads, vehicles and the final price.</p></details>
            <details><summary>Can I email the itinerary to myself?<i class="fa-solid fa-plus"></i></summary><p>Yes. Generate the plan, select “Email me this itinerary,” and enter your email address. A formatted day-by-day copy will be sent to you.</p></details>
            <details><summary>Can the plan work for senior citizens or children?<i class="fa-solid fa-plus"></i></summary><p>Choose a relaxed pace and add mobility, meal or medical considerations under Special requirements. Our team should verify demanding or high-altitude routes before booking.</p></details>
            <details><summary>When is the best time for Spiti and Kinnaur?<i class="fa-solid fa-plus"></i></summary><p>Road access varies by route and weather. The generator provides a seasonal warning, but current road conditions must always be confirmed close to travel.</p></details>
        </div>
    </div>
</section>

<div class="itinerary-modal" id="itineraryContactModal" hidden>
    <button class="modal-backdrop" type="button" data-close-itinerary-modal aria-label="Close"></button>
    <section role="dialog" aria-modal="true" aria-labelledby="itineraryModalTitle">
        <button class="modal-close" type="button" data-close-itinerary-modal>×</button>
        <span class="modal-icon"><i class="fa-solid fa-paper-plane"></i></span>
        <h2 id="itineraryModalTitle">Send your custom itinerary</h2>
        <p data-modal-copy>Share your details and our Himachal team will help refine the plan.</p>
        <form id="itineraryContactForm">
            <input type="hidden" name="mode" value="enquiry">
            <label>Your name<input name="name" required autocomplete="name"></label>
            <div class="generator-row"><label>Email<input type="email" name="email" autocomplete="email"></label><label>Phone / WhatsApp<input name="phone" autocomplete="tel"></label></div>
            <label class="booking-intent">What would you like?<select name="intent"><option>Send an enquiry</option><option>Book this customised tour</option><option>Talk to a trip planner</option></select></label>
            <button type="submit">Send my itinerary <i class="fa-solid fa-arrow-right"></i></button>
            <p class="modal-status" aria-live="polite"></p>
        </form>
    </section>
</div>

<script src="assets/js/itinerary-generator.js?v=20260704-01"></script>
<script src="assets/js/itinerary-rates-v7.js?v=20260714-01"></script>
<script src="assets/js/itinerary-advanced-v4.js?v=20260714-01"></script>
<script src="assets/js/itinerary-complete-v10.js?v=20260714-01"></script>
<script src="assets/js/itinerary-destination-pricing-v11.js?v=20260714-01"></script>
<script src="assets/js/itinerary-fixes-v5.js?v=20260714-01"></script>
<script src="assets/js/itinerary-rate-labels-v8.js?v=20260714-01"></script>
<script src="assets/js/itinerary-polish-v6.js?v=20260714-01"></script>
<script src="assets/js/itinerary-innova-rate-v9.js?v=20260714-01"></script>
<script src="assets/js/custom-itinerary-nav.js?v=20260714-01"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
