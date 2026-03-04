<?php
/**
 * NETFLUX — Watchlist API  (My List)
 * ─────────────────────────────────────────────────
 * GET    /api/watchlist.php              → list all items in My List
 * POST   /api/watchlist.php              → add a movie  { "movie_id": 5 }
 * DELETE /api/watchlist.php              → remove a movie { "movie_id": 5 }
 *
 * All responses are JSON.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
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

$pdo       = getPDO();
$user      = currentUser();
$profileId = (int)$user['profile_id'];
$method    = $_SERVER['REQUEST_METHOD'];
$input     = json_decode(file_get_contents('php://input'), true) ?? [];

// ────────────────────────────────────────────────
switch ($method) {

    // ── GET: return the full watchlist ──────────
    case 'GET':
        $stmt = $pdo->prepare(
            'SELECT m.*, w.added_at
               FROM watchlist w
               JOIN movies m ON m.id = w.movie_id
              WHERE w.profile_id = ?
           ORDER BY w.added_at DESC'
        );
        $stmt->execute([$profileId]);
        $items = $stmt->fetchAll();
        respond(true, 'OK', ['watchlist' => $items, 'count' => count($items)]);
        break;

    // ── POST: add to watchlist ──────────────────
    case 'POST':
        $movieId = (int)($input['movie_id'] ?? 0);
        if (!$movieId) respond(false, 'movie_id is required.', [], 422);

        // Verify movie exists
        $check = $pdo->prepare('SELECT id FROM movies WHERE id = ?');
        $check->execute([$movieId]);
        if (!$check->fetch()) respond(false, 'Movie not found.', [], 404);

        // INSERT IGNORE handles duplicates gracefully
        $pdo->prepare(
            'INSERT IGNORE INTO watchlist (profile_id, movie_id) VALUES (?, ?)'
        )->execute([$profileId, $movieId]);

        respond(true, 'Added to My List.', ['movie_id' => $movieId]);
        break;

    // ── DELETE: remove from watchlist ──────────
    case 'DELETE':
        $movieId = (int)($input['movie_id'] ?? 0);
        if (!$movieId) respond(false, 'movie_id is required.', [], 422);

        $stmt = $pdo->prepare(
            'DELETE FROM watchlist WHERE profile_id = ? AND movie_id = ?'
        );
        $stmt->execute([$profileId, $movieId]);

        if ($stmt->rowCount() === 0)
            respond(false, 'Item not found in your list.', [], 404);

        respond(true, 'Removed from My List.', ['movie_id' => $movieId]);
        break;

    default:
        respond(false, 'Method not allowed.', [], 405);
}
