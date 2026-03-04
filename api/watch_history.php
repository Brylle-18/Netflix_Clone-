<?php
/**
 * NETFLUX — Watch History API  (Continue Watching)
 * ─────────────────────────────────────────────────
 * GET    /api/watch_history.php               → list history (most recent first)
 * POST   /api/watch_history.php               → upsert progress { "movie_id": 5, "progress": 72 }
 * DELETE /api/watch_history.php               → remove entry { "movie_id": 5 }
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

    // ── GET: return watch history ───────────────
    case 'GET':
        $limit = min((int)($_GET['limit'] ?? 10), 50);

        $stmt = $pdo->prepare(
            'SELECT m.*, wh.progress_pct, wh.last_watched
               FROM watch_history wh
               JOIN movies m ON m.id = wh.movie_id
              WHERE wh.profile_id = ?
           ORDER BY wh.last_watched DESC
              LIMIT ?'
        );
        $stmt->execute([$profileId, $limit]);
        $history = $stmt->fetchAll();

        respond(true, 'OK', ['history' => $history, 'count' => count($history)]);
        break;

    // ── POST: create or update progress ────────
    case 'POST':
        $movieId  = (int)($input['movie_id'] ?? 0);
        $progress = min(100, max(0, (int)($input['progress'] ?? 0)));

        if (!$movieId) respond(false, 'movie_id is required.', [], 422);

        // Verify movie exists
        $check = $pdo->prepare('SELECT id FROM movies WHERE id = ?');
        $check->execute([$movieId]);
        if (!$check->fetch()) respond(false, 'Movie not found.', [], 404);

        // UPSERT: insert or update progress
        $pdo->prepare(
            'INSERT INTO watch_history (profile_id, movie_id, progress_pct)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE progress_pct = VALUES(progress_pct),
                                     last_watched = CURRENT_TIMESTAMP'
        )->execute([$profileId, $movieId, $progress]);

        // If watching is complete (>= 95%), optionally remove from history
        // Uncomment the lines below to enable auto-removal on completion:
        // if ($progress >= 95) {
        //     $pdo->prepare('DELETE FROM watch_history WHERE profile_id=? AND movie_id=?')
        //         ->execute([$profileId, $movieId]);
        // }

        respond(true, 'Watch progress saved.', [
            'movie_id' => $movieId,
            'progress' => $progress,
        ]);
        break;

    // ── DELETE: remove from history ─────────────
    case 'DELETE':
        $movieId = (int)($input['movie_id'] ?? 0);
        if (!$movieId) respond(false, 'movie_id is required.', [], 422);

        $stmt = $pdo->prepare(
            'DELETE FROM watch_history WHERE profile_id = ? AND movie_id = ?'
        );
        $stmt->execute([$profileId, $movieId]);

        if ($stmt->rowCount() === 0)
            respond(false, 'Entry not found in watch history.', [], 404);

        respond(true, 'Removed from watch history.', ['movie_id' => $movieId]);
        break;

    default:
        respond(false, 'Method not allowed.', [], 405);
}
