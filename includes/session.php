<?php
/**
 * NETFLUX — Session & Auth Helper
 * ─────────────────────────────────────────────────
 * Include this file at the top of any page/API endpoint
 * that needs to know who is logged in.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

/**
 * Returns true if a user is currently logged in.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && isset($_SESSION['profile_id']);
}

/**
 * Require authentication — redirect to login if not logged in.
 * Call this at the top of any protected page.
 */
function requireAuth(): void
{
    if (!isLoggedIn()) {
        header('Location: /Netflix_Clone--main/auth/login.php');
        exit;
    }
}

/**
 * Require authentication for API endpoints — send JSON 401 instead of redirect.
 */
function requireAuthAPI(): void
{
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized. Please log in.']);
        exit;
    }
}

/**
 * Returns the current logged-in user's session data.
 */
function currentUser(): array
{
    return [
        'user_id'    => $_SESSION['user_id']    ?? null,
        'profile_id' => $_SESSION['profile_id'] ?? null,
        'full_name'  => $_SESSION['full_name']  ?? '',
        'email'      => $_SESSION['email']      ?? '',
        'plan'       => $_SESSION['plan']       ?? 'standard',
    ];
}

/**
 * Log out the current user and destroy the session.
 */
function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
