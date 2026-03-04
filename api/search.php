<?php
/**
 * NETFLUX — Search API
 * ─────────────────────────────────────────────────
 * GET /api/search.php?q=breaking+bad
 * GET /api/search.php?q=crime&type=series
 *
 * Uses MySQL FULLTEXT search with a LIKE fallback.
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

$query = trim($_GET['q'] ?? '');
$type  = $_GET['type'] ?? '';   // optional: 'movie' | 'series'
$limit = min((int)($_GET['limit'] ?? 20), 50);

if (strlen($query) < 2)
    respond(false, 'Search query must be at least 2 characters.', [], 422);

// ── Build the query ──────────────────────────────
$typeClause  = '';
$typeParams  = [];

if (in_array($type, ['movie', 'series'])) {
    $typeClause = ' AND type = ?';
    $typeParams = [$type];
}

// Try FULLTEXT first; fall back to LIKE for short terms
try {
    $sql = 'SELECT *, MATCH(title, genre, description) AGAINST (? IN BOOLEAN MODE) AS score
              FROM movies
             WHERE MATCH(title, genre, description) AGAINST (? IN BOOLEAN MODE)' .
            $typeClause .
           ' ORDER BY score DESC
              LIMIT ?';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge([$query . '*', $query . '*'], $typeParams, [$limit]));
    $results = $stmt->fetchAll();
} catch (PDOException $e) {
    $results = [];
}

// LIKE fallback if FULLTEXT returned nothing (e.g., query is a stop-word)
if (empty($results)) {
    $like = '%' . $query . '%';
    $sql  = 'SELECT * FROM movies
              WHERE (title LIKE ? OR genre LIKE ? OR description LIKE ?)' .
             $typeClause .
            ' ORDER BY rating DESC
               LIMIT ?';

    $stmt = $pdo->prepare($sql);
    $stmt->execute(array_merge([$like, $like, $like], $typeParams, [$limit]));
    $results = $stmt->fetchAll();
}

// Remove the internal score column from output
foreach ($results as &$r) {
    unset($r['score']);
}
unset($r);

respond(true, 'OK', [
    'query'   => $query,
    'results' => $results,
    'count'   => count($results),
]);
