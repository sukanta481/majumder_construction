<?php

const STAGES = ['Foundation', 'Structure', 'Brickwork', 'Finishing', 'Handover'];
const STATUSES = ['ongoing' => 'Ongoing', 'completed' => 'Completed', 'upcoming' => 'Upcoming'];

function config(string $key)
{
    static $config = null;
    if ($config === null) {
        $file = __DIR__ . '/../config.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit('Website setup is not complete.');
        }
        $config = require $file;
        ini_set('display_errors', !empty($config['debug']) ? '1' : '0');
    }
    return $config[$key] ?? null;
}

function read_json(string $name): array
{
    $file = __DIR__ . "/../data/$name.json";
    return is_file($file) ? json_decode(file_get_contents($file), true, 32, JSON_THROW_ON_ERROR) : [];
}

function site(): array
{
    static $site = null;
    return $site ??= read_json('site');
}

/** The one place that decides whether a real project may be public. */
function is_public(array $p): bool
{
    return ($p['published'] ?? false) === true
        && isset(STATUSES[$p['status'] ?? ''])
        && (trim($p['rera_number'] ?? '') !== '' || ($p['rera_exempt_confirmed'] ?? false) === true);
}

function projects(): array
{
    static $list = null;
    if ($list === null) {
        $list = array_values(array_filter(read_json('projects'), 'is_public'));
    }
    return $list;
}

function find_project(string $slug): ?array
{
    foreach (projects() as $p) {
        if ($p['slug'] === $slug) {
            return $p;
        }
    }
    return null;
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    return rtrim(config('base_url'), '/') . '/' . ltrim($path, '/');
}

/** Versioned address of a file in assets/, so it can be cached for long. */
function asset(string $path): string
{
    return url("assets/$path") . '?v=' . filemtime(__DIR__ . "/../../public_html/assets/$path");
}

/** Address of this page without query string, for search engines. */
function canonical(): string
{
    $path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $base = rtrim((string) parse_url(config('base_url'), PHP_URL_PATH), '/');
    if ($base !== '' && strpos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }
    $path = trim(preg_replace('/\.php$/', '', $path), '/');
    return url($path === 'index' ? '' : $path);
}

/** Business details in the format search engines and AI tools read. */
function business_json(): string
{
    $s = site();
    $org = [
        '@type' => 'Organization',
        '@id' => url('#business'),
        'name' => $s['name'],
        'url' => url(),
        'logo' => url('assets/img/brand/logo.png'),
        'description' => "Real estate promoter and builder in {$s['area']}, led by {$s['owner']} since {$s['since']}.",
        'foundingDate' => (string) $s['since'],
        'founder' => ['@type' => 'Person', 'name' => $s['owner']],
        'areaServed' => $s['area'],
        'telephone' => $s['phone'],
        'email' => $s['email'],
    ];
    if (!empty($s['postal'])) {
        $a = $s['postal'];
        $org['address'] = ['@type' => 'PostalAddress', 'streetAddress' => $a['street'], 'addressLocality' => $a['locality'], 'addressRegion' => $a['region'], 'postalCode' => $a['code'], 'addressCountry' => $a['country']];
    } elseif ($s['address'] !== '') {
        $org['address'] = $s['address'];
    }
    if (!empty($s['office_geo'])) {
        $org['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $s['office_geo']['lat'], 'longitude' => $s['office_geo']['lng']];
    }
    if (!empty($s['office_map'])) {
        $org['hasMap'] = $s['office_map'];
    }
    return json_encode(['@context' => 'https://schema.org', '@graph' => [
        $org,
        ['@type' => 'WebSite', '@id' => url('#website'), 'name' => $s['name'], 'url' => url(), 'publisher' => ['@id' => url('#business')]],
        ['@type' => 'WebPage', '@id' => canonical(), 'url' => canonical(), 'isPartOf' => ['@id' => url('#website')], 'about' => ['@id' => url('#business')]],
    ]], JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
}

function stage_text(array $p): string
{
    $n = max(0, min(5, (int) ($p['stage'] ?? 0)));
    if ($n === 5) {
        return 'All 5 stages complete';
    }
    return "$n of 5 stages complete. Next: " . STAGES[$n];
}

/** Short facts about the building, such as "G+4 · 16 flats · 2 BHK, 3 BHK". */
function building_facts(array $p): array
{
    $out = [];
    if (!empty($p['possession'])) {
        $out[] = 'Possession: ' . $p['possession'];
    }
    if (!empty($p['floors'])) {
        $out[] = $p['floors'];
    }
    if (!empty($p['towers']) && (int) $p['towers'] > 1) {
        $out[] = (int) $p['towers'] . ' towers';
    }
    if (!empty($p['flats'])) {
        $out[] = $p['flats'] . ' flats';
    }
    if (!empty($p['flat_types'])) {
        $out[] = implode(', ', $p['flat_types']);
    }
    return $out;
}

/** Floors written out in words, e.g. "G+4" becomes "Ground + 4 floors". */
function floors_text(string $floors): string
{
    return preg_match('/^G\+(\d+)$/', $floors, $m) ? "Ground + {$m[1]} floors" : $floors;
}

/** Land in katha, with square feet (1 katha = 720 sq ft in West Bengal). */
function land_text(float $katha): string
{
    $k = rtrim(rtrim(number_format($katha, 1), '0'), '.');
    return "$k katha (about " . number_format($katha * 720) . ' sq ft)';
}

function show_date(string $date): string
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d ? $d->format('j F Y') : '';
}

function view(string $name, array $data = []): void
{
    extract($data);
    require __DIR__ . "/../includes/$name.php";
}

/** Address of a drawing at a given stage. */
function art(array $q): string
{
    $q['v'] = filemtime(__DIR__ . '/building.php');
    return url('art.php?' . http_build_query($q));
}

/** Steady building shape for a project, so each one looks a little different. */
function project_art(array $p): string
{
    $n = crc32($p['slug']);
    $upper = preg_match('/^G\+(\d+)$/', $p['floors'] ?? '', $m) ? (int) $m[1] : 4 + $n % 2;
    return art(['stage' => $p['stage'], 'levels' => max(4, min(7, $upper + 1)), 'bays' => 4 + intdiv($n, 7) % 2]);
}

function icon(string $name): string
{
    $paths = [
        'phone' => 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z',
        'mail' => 'M2 4h20v16H2zM2 6l10 7L22 6',
        'pin' => 'M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0zM12 7a3 3 0 1 0 0 6 3 3 0 0 0 0-6z',
        'date' => 'M3 5h18v16H3zM3 10h18M8 2v5M16 2v5',
        'chat' => 'M21 11.5a8.4 8.4 0 0 1-12.4 7.4L3 21l2.1-5.4A8.4 8.4 0 1 1 21 11.5z',
        'arrow' => 'M5 12h14M13 6l6 6-6 6',
    ];
    return '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="' . $paths[$name] . '"/></svg>';
}
