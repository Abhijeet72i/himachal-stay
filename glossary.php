<?php
$pageTitle = 'Travel Glossary | Himachal Stay';
$currentPage = 'resources';
include __DIR__ . '/includes/header.php';

function hs_glossary_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function hs_glossary_slug($value)
{
    $slug = strtolower((string) $value);
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

$glossaryTerms = [
    ['term' => '4x4 Taxi', 'definition' => 'A mountain-ready vehicle used for snow, rough roads, and high-altitude routes around Spiti, Kinnaur, Rohtang, and Chitkul.'],
    ['term' => 'Adventure Tour', 'definition' => 'A Himachal package focused on rafting, paragliding, trekking, ziplining, skiing, ATV rides, or other outdoor activities.'],
    ['term' => 'Aerial Thrills', 'definition' => 'High-adrenaline air activities such as paragliding, zipline rides, bungee-style experiences, and scenic flying adventures.'],
    ['term' => 'Atal Tunnel', 'definition' => 'A major all-weather tunnel near Manali that connects Solang Valley with Lahaul and makes Sissu and nearby places easier to visit.'],
    ['term' => 'ATV Ride', 'definition' => 'An off-road quad bike activity often offered in Manali, Shimla, Dharamshala, and adventure zones across Himachal.'],
    ['term' => 'Bhagsu Waterfall', 'definition' => 'A popular waterfall near McLeod Ganj known for short hikes, cafes, mountain views, and Dharamshala sightseeing plans.'],
    ['term' => 'Camping', 'definition' => 'A stay experience in tents or campsites near valleys, rivers, forests, or meadows, usually paired with bonfires and trekking.'],
    ['term' => 'Chail', 'definition' => 'A peaceful hill destination near Shimla, known for forests, viewpoints, heritage stays, and quiet weekend trips.'],
    ['term' => 'Chicham Bridge', 'definition' => 'A famous high-altitude bridge in Spiti, often included in Kaza, Key Monastery, Langza, Hikkim, and Kibber routes.'],
    ['term' => 'Chitkul', 'definition' => 'A scenic village in Kinnaur near the Indo-Tibetan border, loved for riverside views, wooden homes, and peaceful valley stays.'],
    ['term' => 'Custom Himachal Itinerary', 'definition' => 'A flexible route plan built around your travel dates, hotel preference, taxi type, destination list, and trip budget.'],
    ['term' => 'Dharamshala', 'definition' => 'A popular Himachal destination covering McLeod Ganj, Bhagsu Waterfall, cricket stadium, monasteries, cafes, and mountain views.'],
    ['term' => 'Ertiga', 'definition' => 'A comfortable multi-purpose taxi option suitable for small families and groups looking for extra luggage and seating space.'],
    ['term' => 'Exclusions', 'definition' => 'Items not included in a package price, such as personal expenses, extra meals, entry tickets, or activities not mentioned.'],
    ['term' => 'Group Tour', 'definition' => 'A package planned for families, friends, office teams, or larger travel groups using suitable rooms and vehicles.'],
    ['term' => 'Hikkim', 'definition' => 'A high-altitude Spiti village famous for one of the world’s highest post offices and dramatic Himalayan landscapes.'],
    ['term' => 'Himachal Honeymoon Package', 'definition' => 'A romantic Himachal tour with stays, sightseeing, private taxi, scenic locations, and relaxed pacing for couples.'],
    ['term' => 'Homestay', 'definition' => 'A local stay option where travelers experience Himachali hospitality, home-style meals, and a more personal mountain atmosphere.'],
    ['term' => 'Inclusions', 'definition' => 'Services included in a package, such as hotel stay, breakfast, dinner, sightseeing, taxi transfers, and selected activities.'],
    ['term' => 'Innova', 'definition' => 'A premium taxi choice for families and groups needing comfort, luggage space, and reliable performance on long hill routes.'],
    ['term' => 'Itinerary', 'definition' => 'A day-wise travel plan showing routes, sightseeing stops, hotel stays, pickup points, and departure timings.'],
    ['term' => 'Jungle Safari', 'definition' => 'A guided nature or forest experience offered around selected Himachal regions, often paired with sightseeing and adventure plans.'],
    ['term' => 'Kalpa', 'definition' => 'A Kinnaur destination known for Kinner Kailash views, apple orchards, monasteries, and peaceful Himalayan stays.'],
    ['term' => 'Kasol', 'definition' => 'A Parvati Valley destination near Manali, popular for cafes, riverside stays, trekking bases, and Manikaran trips.'],
    ['term' => 'Kaza', 'definition' => 'The main town of Spiti Valley and a base for Key Monastery, Langza, Hikkim, Chicham Bridge, and nearby villages.'],
    ['term' => 'Key Monastery', 'definition' => 'A famous Spiti monastery near Kaza, known for ancient Buddhist culture, hilltop views, and iconic photography spots.'],
    ['term' => 'Khajjiar', 'definition' => 'A meadow destination near Dalhousie, often called mini Switzerland, with pine forests, lake views, and family activities.'],
    ['term' => 'Kinnaur', 'definition' => 'A Himalayan region covering Kalpa, Sangla, Rakcham, Chitkul, apple valleys, monasteries, and dramatic mountain roads.'],
    ['term' => 'Kufri', 'definition' => 'A Shimla-area destination known for snow season, adventure parks, viewpoints, horse rides, and family-friendly sightseeing.'],
    ['term' => 'Lahaul', 'definition' => 'A high-altitude region beyond Atal Tunnel with Sissu, Koksar, monasteries, waterfalls, and wide Himalayan valleys.'],
    ['term' => 'Langza', 'definition' => 'A Spiti village famous for fossils, the Buddha statue, high-altitude views, and quiet cultural experiences.'],
    ['term' => 'Local Sightseeing', 'definition' => 'A short tour covering important attractions within or near one destination, such as Shimla, Manali, or Dharamshala.'],
    ['term' => 'Manali', 'definition' => 'A top Himachal destination known for Solang Valley, Atal Tunnel, river rafting, cafes, snow points, and adventure activities.'],
    ['term' => 'Manikaran', 'definition' => 'A spiritual and scenic stop near Kasol, known for hot springs, gurudwara, temple visits, and Parvati Valley views.'],
    ['term' => 'Meal Plan', 'definition' => 'The food arrangement included with a stay or package, commonly breakfast, dinner, or breakfast and dinner together.'],
    ['term' => 'Nako Lake', 'definition' => 'A peaceful high-altitude lake in Kinnaur, often included in Kinnaur-Spiti routes toward Tabo and Kaza.'],
    ['term' => 'Narkanda', 'definition' => 'A quiet hill town near Shimla, popular for apple orchards, Hatu Peak, snow season, and scenic road trips.'],
    ['term' => 'Paragliding', 'definition' => 'An aerial adventure activity available in selected Himachal regions such as Bir Billing, Manali, and Dharamshala areas.'],
    ['term' => 'Pickup and Drop', 'definition' => 'Taxi service from a starting point to the destination and back, often included in Himachal tour packages.'],
    ['term' => 'River Rafting', 'definition' => 'A water adventure activity offered in places like Manali, Kullu, and Kinnaur depending on season and river conditions.'],
    ['term' => 'Rohtang Pass', 'definition' => 'A famous high mountain pass near Manali, known for snow views, permits, seasonal access, and scenic landscapes.'],
    ['term' => 'Sangla', 'definition' => 'A beautiful Kinnaur valley destination known for riverside stays, orchards, wooden architecture, and Chitkul access.'],
    ['term' => 'Sedan', 'definition' => 'A compact and budget-friendly taxi option suitable for couples, small families, and shorter Himachal sightseeing routes.'],
    ['term' => 'Shimla', 'definition' => 'Himachal’s capital city, popular for Mall Road, Kufri, Narkanda, Mashobra, Chail, colonial charm, and family trips.'],
    ['term' => 'Sissu', 'definition' => 'A scenic Lahaul village beyond Atal Tunnel, known for waterfalls, mountain views, and short Manali day trips.'],
    ['term' => 'Solang Valley', 'definition' => 'A Manali adventure hub known for snow activities, paragliding, ATV rides, ropeway, skiing, and valley views.'],
    ['term' => 'Spiti', 'definition' => 'A high-altitude cold desert region known for Kaza, Key Monastery, Langza, Hikkim, Chicham Bridge, and rugged drives.'],
    ['term' => 'Tabo', 'definition' => 'A historic Spiti village known for its ancient monastery, peaceful setting, and cultural importance on Kinnaur-Spiti routes.'],
    ['term' => 'Taxi Booking', 'definition' => 'A dedicated cab service for transfers, sightseeing, outstation routes, weekend trips, and customized Himachal travel plans.'],
    ['term' => 'Tempo Traveller', 'definition' => 'A larger vehicle used for groups, family tours, corporate trips, and multi-destination Himachal packages.'],
    ['term' => 'Tour Package', 'definition' => 'A bundled travel plan that may include hotel, meals, taxi, sightseeing, route planning, and selected experiences.'],
    ['term' => 'Trekking and Camping', 'definition' => 'A combined outdoor experience involving guided walking trails, tent stays, nature views, and overnight camp arrangements.'],
    ['term' => 'Weekend Trip', 'definition' => 'A short Himachal getaway designed for two to three days, often covering Shimla, Manali, Dharamshala, or Chitkul.'],
    ['term' => 'Ziplining', 'definition' => 'An adventure activity where travelers glide on a cable, available in selected tourist zones across Himachal.'],
    ['term' => 'Zorbing', 'definition' => 'A fun activity where travelers roll inside a large inflatable ball, often found in adventure areas near Manali and Shimla.'],
];

usort($glossaryTerms, function ($a, $b) {
    return strcasecmp($a['term'], $b['term']);
});

$groupedTerms = [];
foreach ($glossaryTerms as $term) {
    $letter = strtoupper(substr($term['term'], 0, 1));
    $letter = preg_match('/[A-Z]/', $letter) ? $letter : '#';
    $groupedTerms[$letter][] = $term;
}

$letters = array_merge(['#'], range('A', 'Z'));

/* Build an absolute project-local asset URL so this works in /staging2/ too. */
$glossaryBasePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($glossaryBasePath === '.' || $glossaryBasePath === '/') {
    $glossaryBasePath = '';
}
$glossaryCssUrl = ($glossaryBasePath ?: '') . '/assets/css/glossary.css?v=20261205-1';
?>


<style id="himachal-glossary-premium-styles">
/* Premium Travel Glossary — isolated page styles */
.glossary-page {
  --gl-ink:#142b35; --gl-muted:#657780; --gl-teal:#087f83;
  --gl-teal-dark:#075e63; --gl-line:#e4eceb; --gl-soft:#f4f8f7;
  width:100%; color:var(--gl-ink); background:#fff; font-family:inherit;
}
.glossary-page, .glossary-page * { box-sizing:border-box; }
.glossary-page a { text-decoration:none; }
.glossary-hero {
  position:relative; isolation:isolate; overflow:hidden;
  padding:clamp(70px,8vw,108px) 22px 58px;
  background:
    radial-gradient(ellipse at 12% 20%,rgba(90,218,174,.24),transparent 34%),
    radial-gradient(ellipse at 88% 15%,rgba(83,166,232,.20),transparent 35%),
    linear-gradient(125deg,#e4f8ed 0%,#edf5ff 52%,#e1f7f0 100%);
  text-align:center;
}
.glossary-hero:before,.glossary-hero:after {
  content:""; position:absolute; z-index:-1; border:1px solid rgba(8,127,131,.12);
  border-radius:50%; pointer-events:none;
}
.glossary-hero:before { width:390px;height:390px;left:-180px;top:-255px; }
.glossary-hero:after { width:480px;height:480px;right:-240px;bottom:-350px; }
.glossary-hero__inner { width:min(100%,1050px); margin:0 auto; }
.glossary-kicker {
  display:inline-flex;align-items:center;gap:9px;padding:9px 15px;margin:0 0 18px;
  border:1px solid rgba(8,127,131,.16);border-radius:999px;
  background:rgba(255,255,255,.72);color:#08736f;
  font-size:11px;font-weight:850;letter-spacing:.13em;text-transform:uppercase;
}
.glossary-kicker:before { content:"";width:7px;height:7px;border-radius:50%;background:#16a078;box-shadow:0 0 0 4px rgba(22,160,120,.12); }
.glossary-hero h1 {
  margin:0;color:#101d22;font-size:clamp(42px,6vw,68px);font-weight:850;
  letter-spacing:-.055em;line-height:1.04;
}
.glossary-hero__inner > p {
  max-width:700px;margin:19px auto 27px;color:#4c626b;
  font-size:clamp(15px,1.5vw,18px);line-height:1.75;
}
.glossary-search-wrap {
  display:flex;align-items:center;gap:12px;width:min(100%,590px);height:58px;
  margin:0 auto 27px;padding:0 18px;border:1px solid rgba(17,68,72,.10);
  border-radius:16px;background:#fff;box-shadow:0 12px 35px rgba(31,79,81,.09);
}
.glossary-search-wrap svg { flex:0 0 auto;color:#698087; }
.glossary-search-wrap input {
  width:100%;height:100%;padding:0;border:0!important;outline:0!important;
  background:transparent!important;box-shadow:none!important;color:#18343b;
  font:inherit;font-size:14px;
}
.glossary-search-wrap input::placeholder { color:#9aa9ad; }
.glossary-search-clear {
  display:none;flex:0 0 auto;border:0;border-radius:8px;padding:6px 9px;
  background:#eef6f4;color:#08736f;font-size:12px;font-weight:750;cursor:pointer;
}
.glossary-search-wrap.has-value .glossary-search-clear { display:block; }
.glossary-alpha {
  display:flex;flex-wrap:wrap;justify-content:center;gap:8px;
  max-width:950px;margin:0 auto;
}
.glossary-alpha a,.glossary-alpha span {
  display:inline-flex;align-items:center;justify-content:center;width:35px;height:35px;
  border:1px solid rgba(30,82,91,.12);border-radius:10px;
  background:rgba(255,255,255,.82);color:#24454d;
  font-size:13px;font-weight:850;transition:all .2s ease;
}
.glossary-alpha a:hover,.glossary-alpha a:focus-visible,.glossary-alpha a.is-active {
  transform:translateY(-2px);border-color:#087f83;background:#087f83;color:#fff;
  box-shadow:0 7px 17px rgba(8,127,131,.19);outline:none;
}
.glossary-alpha span { background:rgba(255,255,255,.35);color:#aab7ba; }
.glossary-directory {
  padding:58px 22px 100px;
  background:linear-gradient(180deg,#fff 0%,#fbfdfd 100%);
}
.glossary-layout {
  display:grid;grid-template-columns:minmax(225px,275px) minmax(0,1fr);
  gap:clamp(28px,4vw,58px);align-items:start;width:min(100%,1180px);margin:0 auto;
}
.glossary-index {
  position:sticky;top:24px;max-height:calc(100vh - 48px);overflow:auto;
  padding:22px 20px;border:1px solid var(--gl-line);border-radius:19px;
  background:#fff;box-shadow:0 12px 35px rgba(22,55,65,.06);
  scrollbar-width:thin;scrollbar-color:#b9d5d2 transparent;
}
.glossary-index:before {
  content:"GLOSSARY INDEX";display:block;margin:0 0 18px;color:#819398;
  font-size:10px;font-weight:900;letter-spacing:.15em;
}
.glossary-index__group {
  display:grid;gap:7px;padding:0 0 15px;margin:0 0 15px;
  border-bottom:1px solid #edf2f1;
}
.glossary-index__group:last-child { padding-bottom:0;margin-bottom:0;border-bottom:0; }
.glossary-index__group > span {
  display:flex;align-items:center;justify-content:center;width:30px;height:30px;
  margin-bottom:3px;border-radius:9px;background:#e8f5f2;color:#08736f;
  font-size:13px;font-weight:900;
}
.glossary-index__group a {
  display:block;padding:4px 3px;color:#526971;font-size:13px;font-weight:550;line-height:1.45;
  border-radius:6px;transition:all .18s ease;
}
.glossary-index__group a:hover,.glossary-index__group a:focus-visible {
  padding-left:9px;background:#f0f8f6;color:#087f83;outline:none;
}
.glossary-content { min-width:0; }
.glossary-results-meta {
  display:flex;justify-content:space-between;align-items:center;gap:12px;
  margin:0 0 22px;color:#71848a;font-size:12px;font-weight:700;
}
.glossary-results-meta strong { color:#173f47; }
.glossary-letter { scroll-margin-top:26px;margin:0 0 48px; }
.glossary-letter > h2 {
  display:flex;align-items:center;gap:14px;margin:0 0 20px;color:#173e47;
  font-size:28px;font-weight:900;letter-spacing:-.045em;line-height:1;
}
.glossary-letter > h2:after {
  content:"";flex:1;height:1px;background:linear-gradient(90deg,#cbdedb,transparent);
}
.glossary-card-grid {
  display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px;
}
.glossary-card {
  position:relative;display:block;min-height:172px;overflow:hidden;
  padding:25px 25px 23px;border:1px solid #e5edeb;border-radius:17px;
  background:#fff;box-shadow:0 7px 22px rgba(24,56,63,.045);
  color:inherit;transition:transform .22s ease,border-color .22s ease,box-shadow .22s ease;
  scroll-margin-top:25px;
}
.glossary-card:before {
  content:"";position:absolute;left:0;top:0;width:4px;height:100%;
  background:linear-gradient(180deg,#159b88,#5ca9d8);opacity:0;transition:opacity .2s ease;
}
.glossary-card:hover,.glossary-card:focus-visible {
  transform:translateY(-5px);border-color:rgba(8,127,131,.4);
  box-shadow:0 17px 34px rgba(24,74,78,.11);outline:none;
}
.glossary-card:hover:before,.glossary-card:focus-visible:before { opacity:1; }
.glossary-card__arrow {
  position:absolute;top:19px;right:20px;display:flex;align-items:center;justify-content:center;
  width:31px;height:31px;border-radius:9px;background:#eff7f5;color:#08736f;
  font-size:17px;transition:all .2s ease;
}
.glossary-card:hover .glossary-card__arrow { transform:translate(2px,-2px);background:#087f83;color:#fff; }
.glossary-card h3 {
  max-width:calc(100% - 42px);margin:0 0 13px;color:#123f48;
  font-size:20px;font-weight:850;letter-spacing:-.025em;line-height:1.25;
}
.glossary-card p { margin:0;color:#5d7077;font-size:14px;line-height:1.75; }
.glossary-card.is-featured { border-color:#cfe7e0;background:linear-gradient(135deg,#f2fbf7,#f4f9ff); }
.glossary-card.is-featured h3 { color:#086d70; }
.glossary-empty {
  display:none;padding:36px 25px;border:1px dashed #cbdcda;border-radius:16px;
  background:#f8fbfa;text-align:center;color:#61777d;
}
.glossary-empty strong { display:block;margin-bottom:7px;color:#173e47;font-size:18px; }
.glossary-card.is-hidden,.glossary-letter.is-hidden { display:none!important; }
.glossary-index__group.is-hidden { display:none!important; }
@media(max-width:920px) {
  .glossary-layout { grid-template-columns:1fr; }
  .glossary-index {
    position:relative;top:auto;display:flex;gap:20px;max-height:245px;overflow:auto;padding:17px;
  }
  .glossary-index:before { display:none; }
  .glossary-index__group {
    flex:0 0 165px;padding:0 14px 0 0;margin:0;border-right:1px solid #edf1f1;border-bottom:0;
  }
  .glossary-index__group:last-child { border-right:0; }
}
@media(max-width:620px) {
  .glossary-hero { padding:58px 16px 43px; }
  .glossary-hero h1 { font-size:clamp(38px,11vw,50px); }
  .glossary-hero__inner>p { margin:15px auto 22px;font-size:14px;line-height:1.7; }
  .glossary-search-wrap { height:53px;border-radius:13px; }
  .glossary-alpha { gap:6px; }
  .glossary-alpha a,.glossary-alpha span { width:31px;height:31px;border-radius:8px;font-size:12px; }
  .glossary-directory { padding:37px 15px 65px; }
  .glossary-layout { gap:24px; }
  .glossary-index { border-radius:14px; }
  .glossary-card-grid { grid-template-columns:1fr;gap:12px; }
  .glossary-card { min-height:0;padding:22px 21px;border-radius:15px; }
  .glossary-card h3 { font-size:18px; }
  .glossary-card p { font-size:13px;line-height:1.7; }
  .glossary-letter { margin-bottom:36px; }
  .glossary-letter>h2 { margin-bottom:16px;font-size:24px; }
}
@media(prefers-reduced-motion:reduce) {
  .glossary-page * { scroll-behavior:auto!important;transition-duration:.01ms!important; }
}
</style>

<div class="glossary-page">
    <section class="glossary-hero">
        <div class="glossary-hero__inner">
            <span class="glossary-kicker">Himachal Stay Resources</span>
            <h1>Travel Glossary</h1>
            <p>Read up on Himachal travel terms, route names, taxi types, stay categories, and local planning words you will see while booking your mountain trip.</p>
            <div class="glossary-search-wrap" id="glossarySearchWrap">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"></circle>
                    <path d="m16 16 4.2 4.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path>
                </svg>
                <input type="search" id="glossarySearch" placeholder="Search destinations, taxi types, travel terms..." autocomplete="off" aria-label="Search glossary terms">
                <button type="button" class="glossary-search-clear" id="glossarySearchClear">Clear</button>
            </div>
            <nav class="glossary-alpha" aria-label="Glossary alphabet">
                <?php foreach ($letters as $letter): ?>
                    <?php if (isset($groupedTerms[$letter])): ?>
                        <a href="#glossary-<?php echo hs_glossary_escape(strtolower($letter === '#' ? 'num' : $letter)); ?>"><?php echo hs_glossary_escape($letter); ?></a>
                    <?php else: ?>
                        <span aria-disabled="true"><?php echo hs_glossary_escape($letter); ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <section class="glossary-directory">
        <div class="glossary-layout">
            <aside class="glossary-index" aria-label="Glossary index">
                <?php foreach ($groupedTerms as $letter => $terms): ?>
                    <div class="glossary-index__group">
                        <span><?php echo hs_glossary_escape($letter); ?></span>
                        <?php foreach ($terms as $term): ?>
                            <a href="#<?php echo hs_glossary_escape(hs_glossary_slug($term['term'])); ?>"><?php echo hs_glossary_escape($term['term']); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </aside>

            <div class="glossary-content">
                <div class="glossary-results-meta">
                    <span>Explore the Himachal travel dictionary</span>
                    <span><strong id="glossaryVisibleCount"><?php echo count($glossaryTerms); ?></strong> terms</span>
                </div>
                <div class="glossary-empty" id="glossaryEmpty">
                    <strong>No matching terms found</strong>
                    Try another destination, activity, or travel keyword.
                </div>
                <?php $cardIndex = 0; ?>
                <?php foreach ($groupedTerms as $letter => $terms): ?>
                    <section class="glossary-letter" id="glossary-<?php echo hs_glossary_escape(strtolower($letter === '#' ? 'num' : $letter)); ?>">
                        <h2><?php echo hs_glossary_escape($letter); ?></h2>
                        <div class="glossary-card-grid">
                            <?php foreach ($terms as $term): ?>
                                <?php $cardIndex++; ?>
                                <a class="glossary-card <?php echo $cardIndex % 5 === 0 ? 'is-featured' : ''; ?>"
                                   id="<?php echo hs_glossary_escape(hs_glossary_slug($term['term'])); ?>"
                                   href="tours.php"
                                   aria-label="<?php echo hs_glossary_escape($term['term']); ?>: explore Himachal tours">
                                    <span class="glossary-card__arrow" aria-hidden="true">↗</span>
                                    <h3><?php echo hs_glossary_escape($term['term']); ?></h3>
                                    <p><?php echo hs_glossary_escape($term['definition']); ?></p>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    const root = document.querySelector('.glossary-page');
    if (!root) return;

    const input = document.getElementById('glossarySearch');
    const clear = document.getElementById('glossarySearchClear');
    const wrap = document.getElementById('glossarySearchWrap');
    const count = document.getElementById('glossaryVisibleCount');
    const empty = document.getElementById('glossaryEmpty');
    const cards = Array.from(root.querySelectorAll('.glossary-card'));
    const sections = Array.from(root.querySelectorAll('.glossary-letter'));
    const groups = Array.from(root.querySelectorAll('.glossary-index__group'));
    const alphaLinks = Array.from(root.querySelectorAll('.glossary-alpha a'));

    function filterTerms() {
        const query = (input.value || '').trim().toLocaleLowerCase();
        let visible = 0;

        cards.forEach(function (card) {
            const matches = !query || card.textContent.toLocaleLowerCase().includes(query);
            card.classList.toggle('is-hidden', !matches);
            if (matches) visible++;
        });

        sections.forEach(function (section) {
            const hasVisible = section.querySelector('.glossary-card:not(.is-hidden)');
            section.classList.toggle('is-hidden', !hasVisible);
        });

        groups.forEach(function (group) {
            const links = Array.from(group.querySelectorAll('a'));
            const visibleLinks = links.filter(function (link) {
                const targetId = (link.getAttribute('href') || '').replace(/^#/, '');
                const target = document.getElementById(targetId);
                return target && !target.classList.contains('is-hidden');
            });
            group.classList.toggle('is-hidden', visibleLinks.length === 0);
            links.forEach(function (link) {
                const targetId = (link.getAttribute('href') || '').replace(/^#/, '');
                const target = document.getElementById(targetId);
                link.style.display = target && !target.classList.contains('is-hidden') ? '' : 'none';
            });
        });

        count.textContent = String(visible);
        empty.style.display = visible ? 'none' : 'block';
        wrap.classList.toggle('has-value', !!query);
    }

    input.addEventListener('input', filterTerms);
    clear.addEventListener('click', function () {
        input.value = '';
        filterTerms();
        input.focus();
    });

    alphaLinks.forEach(function (link) {
        link.addEventListener('click', function () {
            alphaLinks.forEach(function (item) { item.classList.remove('is-active'); });
            link.classList.add('is-active');
        });
    });
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
