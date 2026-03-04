<?php
/**
 * NETFLUX — Movies API
 * ─────────────────────────────────────────────────
 * GET /api/movies.php?category=trending
 * GET /api/movies.php?category=picks
 * GET /api/movies.php?category=awards
 * GET /api/movies.php?id=5
 * GET /api/movies.php?category=all
 *
 * All responses are JSON.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';

requireAuthAPI();

function respond(bool $success, string $message, array $data = [], int $code = 200): void
{
    http_response_code($code);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

$pdo = getPDO();
$user = currentUser();

// ── Single movie by ID ───────────────────────────
if (isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM movies WHERE id = ?');
    $stmt->execute([$id]);
    $movie = $stmt->fetch();

    if (!$movie) respond(false, 'Movie not found.', [], 404);

    // Is it in the user's watchlist?
    $wl = $pdo->prepare(
        'SELECT id FROM watchlist WHERE profile_id = ? AND movie_id = ?'
    );
    $wl->execute([$user['profile_id'], $id]);
    $movie['in_watchlist'] = (bool)$wl->fetch();

    respond(true, 'OK', ['movie' => $movie]);
}

// ── Rows by category ─────────────────────────────
$allowedCategories = ['trending', 'picks', 'awards', 'all'];
$category = $_GET['category'] ?? 'all';

if (!in_array($category, $allowedCategories))
    respond(false, 'Invalid category.', [], 400);

if ($category === 'all') {
    $stmt = $pdo->query('SELECT * FROM movies ORDER BY category, id');
} else {
    $stmt = $pdo->prepare('SELECT * FROM movies WHERE category = ? ORDER BY id');
    $stmt->execute([$category]);
}

$movies = $stmt->fetchAll();

// Attach watchlist flag for each movie
if ($user['profile_id']) {
    $profileId = $user['profile_id'];
    $wlStmt = $pdo->prepare(
        'SELECT movie_id FROM watchlist WHERE profile_id = ?'
    );
    $wlStmt->execute([$profileId]);
    $inWatchlist = array_column($wlStmt->fetchAll(), 'movie_id');

    foreach ($movies as &$m) {
        $m['in_watchlist'] = in_array($m['id'], $inWatchlist);
    }
    unset($m);
}

respond(true, 'OK', ['movies' => $movies, 'count' => count($movies)]);
