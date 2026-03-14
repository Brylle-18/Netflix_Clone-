<?php
/**
 * NETFLUX — Login Page
 */
require_once __DIR__ . '/../includes/session.php';

// Already logged in → go to home
if (isLoggedIn()) {
    header('Location: /Netflix_Clone--main/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/db.php';

    $email    = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $pdo  = getPDO();
        $stmt = $pdo->prepare('SELECT id, password_hash, full_name, plan FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'Incorrect email or password. Please try again.';
        } else {
            $pStmt = $pdo->prepare('SELECT id FROM profiles WHERE user_id = ? ORDER BY id LIMIT 1');
            $pStmt->execute([$user['id']]);
            $profile = $pStmt->fetch();

            $_SESSION['user_id']    = (int)$user['id'];
            $_SESSION['profile_id'] = (int)($profile['id'] ?? 0);
            $_SESSION['full_name']  = $user['full_name'];
            $_SESSION['email']      = $email;
            $_SESSION['plan']       = $user['plan'];

            header('Location: /Netflix_Clone--main/index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Netflux — Sign In</title>
  <link rel="icon" type="image/svg+xml" href="/Netflix_Clone--main/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'DM Sans', sans-serif;
      background: #141414;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background-image: url('https://assets.nflxext.com/ffe/siteui/vlv3/79fe83d4-7ef6-4691-9ec9-e820f6971c8a/web/IN-en-20241209-TRIFECTA-perspective/hero-background-video-poster.jpg');
      background-size: cover;
      background-position: center;
    }

    body::before {
      content: '';
      position: fixed; inset: 0;
      background: rgba(0,0,0,0.65);
      z-index: 0;
    }

    .auth-nav {
      position: fixed; top: 0; left: 0; right: 0;
      padding: 20px 56px;
      z-index: 10;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .auth-logo {
      font-family: 'Bebas Neue', sans-serif;
      font-size: 2.2rem;
      color: #e50914;
      text-decoration: none;
      letter-spacing: 2px;
    }

    .auth-card {
      position: relative;
      z-index: 1;
      background: rgba(0,0,0,0.82);
      border-radius: 8px;
      padding: 60px 68px 80px;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 8px 40px rgba(0,0,0,0.6);
    }

    .auth-card h1 {
      font-size: 2rem;
      font-weight: 600;
      color: #fff;
      margin-bottom: 28px;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group input {
      width: 100%;
      padding: 16px 20px;
      background: #333;
      border: 1px solid transparent;
      border-radius: 4px;
      color: #fff;
      font-size: 1rem;
      font-family: 'DM Sans', sans-serif;
      outline: none;
      transition: border-color .2s, background .2s;
    }

    .form-group input:focus {
      border-color: #aaa;
      background: #454545;
    }

    .form-group input::placeholder { color: #8c8c8c; }

    .error-msg {
      background: #e87c03;
      border-radius: 4px;
      padding: 10px 14px;
      color: #fff;
      font-size: 0.9rem;
      margin-bottom: 16px;
    }

    .btn-signin {
      width: 100%;
      padding: 16px;
      background: #e50914;
      border: none;
      border-radius: 4px;
      color: #fff;
      font-size: 1rem;
      font-weight: 600;
      font-family: 'DM Sans', sans-serif;
      cursor: pointer;
      margin-top: 8px;
      transition: background .2s;
    }

    .btn-signin:hover { background: #f40612; }

    .auth-footer {
      margin-top: 16px;
      color: #737373;
      font-size: 0.95rem;
    }

    .auth-footer a {
      color: #fff;
      text-decoration: none;
    }

    .auth-footer a:hover { text-decoration: underline; }

    .divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 28px 0;
      color: #737373;
      font-size: 0.8rem;
    }

    .divider::before, .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: #444;
    }

    .demo-hint {
      font-size: 0.82rem;
      color: #737373;
      margin-top: 20px;
      padding: 12px;
      background: rgba(255,255,255,0.04);
      border-radius: 4px;
      border-left: 3px solid #e50914;
    }

    @media (max-width: 600px) {
      .auth-card { padding: 40px 24px 60px; border-radius: 0; }
      .auth-nav  { padding: 16px 24px; }
    }
  </style>
</head>
<body>

  <nav class="auth-nav">
    <a href="/Netflix_Clone--main/auth/login.php" class="auth-logo">NETFLUX</a>
  </nav>

  <div class="auth-card">
    <h1>Sign In</h1>

    <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
      <div class="form-group">
        <input type="email" name="email" placeholder="Email address"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required autofocus />
      </div>
      <div class="form-group">
        <input type="password" name="password" placeholder="Password" required />
      </div>
      <button type="submit" class="btn-signin">Sign In</button>
    </form>

    <div class="divider">OR</div>

    <div class="auth-footer">
      New to Netflux? <a href="/Netflix_Clone--main/auth/register.php">Sign up now.</a>
    </div>

    <div class="demo-hint">
      <strong>Demo account:</strong><br/>
      Email: <code>demo@netflux.com</code><br/>
      Password: <code>password123</code>
    </div>
  </div>

</body>
</html>
