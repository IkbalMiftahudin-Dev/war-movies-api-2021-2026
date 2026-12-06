<?php
/**
 * War Movies API (2021 - 2026)
 * RESTful JSON API serving 50 curated war films from 2021 to 2026.
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'code' => 405,
        'message' => 'Method Not Allowed. Only GET requests are supported.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$dataFile = __DIR__ . '/data/movies.json';
if (!file_exists($dataFile)) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'code' => 500,
        'message' => 'Dataset file data/movies.json not found.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$raw = file_get_contents($dataFile);
// Strip UTF-8 BOM if present
$raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
$movies = json_decode($raw, true);

if (!is_array($movies)) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'code' => 500,
        'message' => 'Failed to parse data/movies.json.'
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function respond($data, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

$action = isset($_GET['action']) ? strtolower(trim($_GET['action'])) : '';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// 1. Get single movie by ID (1 - 50)
if ($id !== null && $id > 0) {
    foreach ($movies as $movie) {
        if ((int) $movie['id'] === $id) {
            respond([
                'status' => 'success',
                'code' => 200,
                'data' => $movie
            ]);
        }
    }
    respond([
        'status' => 'error',
        'code' => 404,
        'message' => "Movie with id={$id} not found. Valid IDs are 1 to " . count($movies) . '.'
    ], 404);
}

// 2. List all 50 individual API endpoints
if ($action === 'endpoints') {
    $endpoints = array_map(static function ($m) {
        return [
            'id' => $m['id'],
            'title' => $m['title'],
            'year' => $m['year'],
            'endpoint' => $m['api_endpoint'],
            'clean_endpoint' => '/movies/' . $m['id']
        ];
    }, $movies);

    respond([
        'status' => 'success',
        'code' => 200,
        'total_endpoints' => count($endpoints),
        'endpoints' => $endpoints
    ]);
}

// 3. List data sources
if ($action === 'sources') {
    respond([
        'status' => 'success',
        'code' => 200,
        'sources' => [
            [
                'name' => 'Wikipedia MediaWiki API',
                'url' => 'https://en.wikipedia.org/w/api.php',
                'description' => 'Used to query war film categories (2021-2026) and retrieve verified summaries and article URLs.'
            ],
            [
                'name' => 'Wikipedia Categories: 2021-2026 War Films & War Drama Films',
                'urls' => [
                    'https://en.wikipedia.org/wiki/Category:2021_war_films',
                    'https://en.wikipedia.org/wiki/Category:2022_war_films',
                    'https://en.wikipedia.org/wiki/Category:2023_war_films',
                    'https://en.wikipedia.org/wiki/Category:2024_war_films',
                    'https://en.wikipedia.org/wiki/Category:2025_war_films',
                    'https://en.wikipedia.org/wiki/Category:2026_war_films'
                ],
                'description' => 'Primary curated list of theatrical and streaming war films per release year.'
            ],
            [
                'name' => 'TMDB (The Movie Database)',
                'url' => 'https://www.themoviedb.org/',
                'description' => 'External reference for posters, cast, and genre ID 10752 (War).'
            ],
            [
                'name' => 'IMDb (Internet Movie Database)',
                'url' => 'https://www.imdb.com/',
                'description' => 'External reference for ratings, release dates, and credits.'
            ]
        ]
    ]);
}

// 4. Stats per year and country
if ($action === 'stats') {
    $byYear = [];
    foreach ($movies as $m) {
        $y = (string) $m['year'];
        $byYear[$y] = ($byYear[$y] ?? 0) + 1;
    }
    ksort($byYear);

    respond([
        'status' => 'success',
        'code' => 200,
        'total_movies' => count($movies),
        'year_range' => '2021-2026',
        'by_year' => $byYear
    ]);
}

// 5. Filter & search movies
$filtered = $movies;

if (isset($_GET['year']) && $_GET['year'] !== '') {
    $yearFilter = (int) $_GET['year'];
    $filtered = array_filter($filtered, static fn($m) => (int) $m['year'] === $yearFilter);
}

if (isset($_GET['from']) && $_GET['from'] !== '') {
    $fromYear = (int) $_GET['from'];
    $filtered = array_filter($filtered, static fn($m) => (int) $m['year'] >= $fromYear);
}

if (isset($_GET['to']) && $_GET['to'] !== '') {
    $toYear = (int) $_GET['to'];
    $filtered = array_filter($filtered, static fn($m) => (int) $m['year'] <= $toYear);
}

if (isset($_GET['country']) && trim($_GET['country']) !== '') {
    $countryQuery = strtolower(trim($_GET['country']));
    $filtered = array_filter($filtered, static fn($m) => stripos($m['country'], $countryQuery) !== false);
}

if (isset($_GET['q']) && trim($_GET['q']) !== '') {
    $q = strtolower(trim($_GET['q']));
    $filtered = array_filter($filtered, static function ($m) use ($q) {
        return stripos($m['title'], $q) !== false
            || stripos($m['synopsis'], $q) !== false
            || stripos($m['subgenre'], $q) !== false;
    });
}

$filtered = array_values($filtered);
$total = count($filtered);

// Optional pagination
$limit = isset($_GET['limit']) ? max(1, min(100, (int) $_GET['limit'])) : $total;
$page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$offset = ($page - 1) * $limit;
$paged = $limit > 0 ? array_slice($filtered, $offset, $limit) : $filtered;

respond([
    'status' => 'success',
    'code' => 200,
    'total' => $total,
    'count' => count($paged),
    'page' => $page,
    'limit' => $limit,
    'data' => $paged
]);
