<?php
require_once __DIR__ . '/../private/lib/app.php';

$rows = [];
foreach (['' => 'index', 'projects' => 'projects', 'about' => 'about', 'contact' => 'contact', 'privacy' => 'privacy', 'rera-disclaimer' => 'rera-disclaimer'] as $path => $file) {
    $rows[] = [url($path), gmdate('Y-m-d', filemtime(__DIR__ . "/$file.php"))];
}
foreach (projects() as $p) {
    if (empty($p['sample'])) {
        $rows[] = [url('projects/' . $p['slug']), $p['last_updated'] ?? ''];
    }
}
header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n", '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', "\n";
foreach ($rows as [$loc, $date]) {
    echo '<url><loc>', e($loc), '</loc>', $date !== '' ? '<lastmod>' . e($date) . '</lastmod>' : '', "</url>\n";
}
echo "</urlset>\n";
