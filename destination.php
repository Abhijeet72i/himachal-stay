<?php
/** Main destination router. Keep this file in the project root. */
$destination = strtolower(trim((string)($_GET['destination'] ?? 'shimla')));
$destination = preg_replace('/[^a-z0-9-]+/', '-', $destination);
$destination = trim($destination, '-');
$routes = [
    'shimla' => 'destination-details-shimla.php',
    'manali' => 'destination-details-manali.php',
    'kinnaur' => 'destination-details-kinnaur.php',
    'dharamshala' => 'destination-details-dharamshala.php',
    'spiti' => 'destination-details-spiti.php',
    'lahaul-spiti' => 'destination-details-spiti.php',
    'kufri' => 'destination-details-kufri.php',
    'narkanda' => 'destination-details-narkanda.php',
    'tattapani' => 'destination-details-tattapani.php',
    'mashobra' => 'destination-details-mashobra.php',
    'chail' => 'destination-details-chail.php',
    'rohtang-pass' => 'destination-details-rohtang-pass.php',
    'atal-tunnel' => 'destination-details-atal-tunnel.php',
    'solang-valley' => 'destination-details-solang-valley.php',
    'kasol' => 'destination-details-kasol.php',
    'manikaran' => 'destination-details-manikaran.php',
    'sissu' => 'destination-details-sissu.php',
    'koksar' => 'destination-details-koksar.php',
    'chitkul' => 'destination-details-chitkul.php',
    'kalpa' => 'destination-details-kalpa.php',
    'sangla' => 'destination-details-sangla.php',
    'rakcham' => 'destination-details-rakcham.php',
    'mcleod-ganj' => 'destination-details-mcleod-ganj.php',
    'khajjiar' => 'destination-details-khajjiar.php',
    'dalhousie' => 'destination-details-dalhousie.php',
    'cricket-stadium' => 'destination-details-cricket-stadium.php',
    'bhagsu-waterfall' => 'destination-details-bhagsu-waterfall.php',
    'nako-lake' => 'destination-details-nako-lake.php',
    'tabo' => 'destination-details-tabo.php',
    'kaza' => 'destination-details-kaza.php',
    'key-monastery' => 'destination-details-key-monastery.php',
    'langza' => 'destination-details-langza.php',
    'hikkim' => 'destination-details-hikkim.php',
    'chicham-bridge' => 'destination-details-chicham-bridge.php',
    'lahaul' => 'destination-details-spiti.php',
    'lahaul-and-spiti' => 'destination-details-spiti.php',
 ];
$target = $routes[$destination] ?? null;
if ($target === null) {
    http_response_code(404);
    exit('Destination not found.');
}
$targetPath = __DIR__ . DIRECTORY_SEPARATOR . $target;
if (!is_file($targetPath)) {
    http_response_code(404);
    exit('Destination page not found: ' . htmlspecialchars($target, ENT_QUOTES, 'UTF-8'));
}
require $targetPath;
