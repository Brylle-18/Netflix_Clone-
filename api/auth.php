<?php
/**
 * NETFLUX — Authentication API
 * ─────────────────────────────────────────────────
 * POST /api/auth.php?action=register
 * POST /api/auth.php?action=login
 * POST /api/auth.php?action=logout
 * GET  /api/auth.php?action=me
 *
 * All responses are JSON.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/session.php';

$action = $_GET['action'] ?? '';

// ── Helper: send JSON response ───────────────────
function respond(bool $success, string $message, array $data = [], int $code = 200): void
{
    http_response_code($code);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

// ── Parse JSON body ──────────────────────────────
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// ════════════════════════════════════════════════
switch ($action) {

    // ── REGISTER ────────────────────────────────
    case 'register':
        $fullName = trim($input['full_name'] ?? '');
        $email    = trim(strtolower($input['email'] ?? ''));
        $password = $input['password'] ?? '';
        $plan     = in_array($input['plan'] ?? '', ['basic','standard','premium'])
                    ? $input['plan'] : 'standard';

        if (!$fullName || !$email || !$password)
            respond(false, 'Full name, email, and password are required.', [], 422);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            respond(false, 'Invalid email address.', [], 422);

        if (strlen($password) < 8)
            respond(false, 'Password must be at least 8 characters.', [], 422);

        $pdo = getPDO();

        // Check unique email
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch())
            respond(false, 'An account with that email already exists.', [], 409);

        $hash = password_hash($password, PASSWORD_BCRYPT);

        $pdo->prepare('INSERT INTO users (email, password_hash, full_name, plan) VALUES (?, ?, ?, ?)')
            ->execute([$email, $hash, $fullName, $plan]);

        $userId = (int)$pdo->lastInsertId();

        // Auto-create a default profile
        $pdo->prepare('INSERT INTO profiles (user_id, name, avatar_seed) VALUES (?, ?, ?)')
            ->execute([$userId, $fullName, uniqid('', true)]);

        $profileId = (int)$pdo->lastInsertId();

        // Start session
        $_SESSION['user_id']    = $userId;
        $_SESSION['profile_id'] = $profileId;
        $_SESSION['full_name']  = $fullName;
        $_SESSION['email']      = $email;
        $_SESSION['plan']       = $plan;

        respond(true, 'Account created successfully.', [
            'user' => ['id' => $userId, 'full_name' => $fullName, 'email' => $email, 'plan' => $plan]
        ], 201);
        break;

    // ── LOGIN ────────────────────────────────────
    case 'login':
        $email    = trim(strtolower($input['email'] ?? ''));
        $password = $input['password'] ?? '';

        if (!$email || !$password)
            respond(false, 'Email and password are required.', [], 422);

        $pdo  = getPDO();
        $stmt = $pdo->prepare('SELECT id, password_hash, full_name, plan FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash']))
            respond(false, 'Invalid email or password.', [], 401);

        // Fetch first profile for this user
        $pStmt = $pdo->prepare('SELECT id FROM profiles WHERE user_id = ? ORDER BY id LIMIT 1');
        $pStmt->execute([$user['id']]);
        $profile = $pStmt->fetch();

        $_SESSION['user_id']    = (int)$user['id'];
        $_SESSION['profile_id'] = (int)($profile['id'] ?? 0);
        $_SESSION['full_name']  = $user['full_name'];
        $_SESSION['email']      = $email;
        $_SESSION['plan']       = $user['plan'];

        respond(true, 'Login successful.', [
            'user' => [
                'id'         => (int)$user['id'],
                'full_name'  => $user['full_name'],
                'email'      => $email,
                'plan'       => $user['plan'],
                'profile_id' => (int)($profile['id'] ?? 0),
            ]
        ]);
        break;

    // ── LOGOUT ───────────────────────────────────
    case 'logout':
        logout();
        respond(true, 'Logged out successfully.');
        break;

    // ── ME (returns current session user) ────────
    case 'me':
        if (!isLoggedIn())
            respond(false, 'Not authenticated.', [], 401);

        respond(true, 'Authenticated.', ['user' => currentUser()]);
        break;

    default:
        respond(false, 'Unknown action.', [], 400);
}
