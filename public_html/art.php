<?php
require_once __DIR__ . '/../private/lib/building.php';
$pick = fn($k, $min, $max, $d) => max($min, min($max, (int) ($_GET[$k] ?? $d)));
header('Content-Type: image/svg+xml');
header('Cache-Control: public, max-age=31536000');
echo building_svg($pick('stage', 0, 5, 5), $pick('levels', 4, 7, 5), $pick('bays', 3, 5, 4), !empty($_GET['dusk']));
