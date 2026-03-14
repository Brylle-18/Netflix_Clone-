<?php
/**
 * NETFLUX — Register Page
 */
require_once __DIR__ . '/../includes/session.php';

if (isLoggedIn()) {
    header('Location: /Netflix_Clone--main/index.php');
    exit;
}

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../config/db.php';

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';
    $plan     = in_array($_POST['plan'] ?? '', ['basic','standard','premium'])
                ? $_POST['plan'] : 'standard';

    if (!$fullName || !$email || !$password || !$confirm) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo = getPDO();

        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'An account with that email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);

            $pdo->prepare('INSERT INTO users (email, password_hash, full_name, plan) VALUES (?, ?, ?, ?)')
                ->execute([$email, $hash, $fullName, $plan]);

            $userId = (int)$pdo->lastInsertId();

            $pdo->prepare('INSERT INTO profiles (user_id, name, avatar_seed) VALUES (?, ?, ?)')
                ->execute([$userId, $fullName, uniqid('', true)]);

            $profileId = (int)$pdo->lastInsertId();

            $_SESSION['user_id']    = $userId;
            $_SESSION['profile_id'] = $profileId;
            $_SESSION['full_name']  = $fullName;
            $_SESSION['email']      = $email;
            $_SESSION['plan']       = $plan;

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
  <title>Netflux — Create Account</title>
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
      margin-bottom: 8px;
    }

    .auth-card p.subtitle {
      color: #737373;
      margin-bottom: 28px;
      font-size: 0.95rem;
    }

    .form-group {
      margin-bottom: 16px;
    }

    .form-group input,
    .form-group select {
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
      appearance: none;
    }

    .form-group input:focus,
    .form-group select:focus {
      border-color: #aaa;
      background: #454545;
    }

    .form-group input::placeholder { color: #8c8c8c; }

    .form-group select option { background: #333; }

    .plan-label {
      font-size: 0.8rem;
      color: #737373;
      margin-bottom: 6px;
      display: block;
    }

    .plan-options {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      margin-bottom: 16px;
    }

    .plan-option input[type=radio] { display: none; }

    .plan-option label {
      display: block;
      padding: 10px 6px;
      border: 1.5px solid #444;
      border-radius: 4px;
      text-align: center;
      cursor: pointer;
      transition: border-color .2s, background .2s;
      font-size: 0.88rem;
      color: #ccc;
    }

    .plan-option label span.price {
      display: block;
      font-size: 0.75rem;
      color: #737373;
      margin-top: 2px;
    }

    .plan-option input:checked + label {
      border-color: #e50914;
      background: rgba(229,9,20,0.1);
      color: #fff;
    }

    .error-msg {
      background: #e87c03;
      border-radius: 4px;
      padding: 10px 14px;
      color: #fff;
      font-size: 0.9rem;
      margin-bottom: 16px;
    }

    .btn-register {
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

    .btn-register:hover { background: #f40612; }

    .auth-footer {
      margin-top: 16px;
      color: #737373;
      font-size: 0.95rem;
    }

    .auth-footer a { color: #fff; text-decoration: none; }
    .auth-footer a:hover { text-decoration: underline; }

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
    <h1>Create Account</h1>
    <p class="subtitle">Start watching unlimited movies and series.</p>

    <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="on">
      <div class="form-group">
        <input type="text" name="full_name" placeholder="Full name"
               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>"
               required autofocus />
      </div>
      <div class="form-group">
        <input type="email" name="email" placeholder="Email address"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               required />
      </div>
      <div class="form-group">
        <input type="password" name="password" placeholder="Password (min 8 chars)" required />
      </div>
      <div class="form-group">
        <input type="password" name="confirm_password" placeholder="Confirm password" required />
      </div>

      <span class="plan-label">Choose a plan:</span>
      <div class="plan-options">
        <div class="plan-option">
          <input type="radio" name="plan" id="plan_basic" value="basic"
                 <?= (($_POST['plan'] ?? 'standard') === 'basic') ? 'checked' : '' ?>>
          <label for="plan_basic">
            Basic
            <span class="price">$6.99/mo</span>
          </label>
        </div>
        <div class="plan-option">
          <input type="radio" name="plan" id="plan_standard" value="standard"
                 <?= (($_POST['plan'] ?? 'standard') === 'standard') ? 'checked' : '' ?>>
          <label for="plan_standard">
            Standard
            <span class="price">$15.49/mo</span>
          </label>
        </div>
        <div class="plan-option">
          <input type="radio" name="plan" id="plan_premium" value="premium"
                 <?= (($_POST['plan'] ?? 'standard') === 'premium') ? 'checked' : '' ?>>
          <label for="plan_premium">
            Premium
            <span class="price">$22.99/mo</span>
          </label>
        </div>
      </div>

      <button type="submit" class="btn-register">Create Account</button>
    </form>

    <div class="auth-footer" style="margin-top:20px;">
      Already have an account? <a href="/Netflix_Clone--main/auth/login.php">Sign in.</a>
    </div>
  </div>

</body>
</html>
