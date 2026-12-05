<?php
/** Backward-compatible URL for existing website links. */
$destination = strtolower(trim((string)($_GET['destination'] ?? 'shimla')));
$destination = preg_replace('/[^a-z0-9-]+/', '-', $destination);
$destination = trim($destination, '-');
header('Location: destination.php?destination=' . rawurlencode($destination), true, 302);
exit;
