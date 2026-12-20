<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$mode  = ($_GET['mode'] ?? 'login') === 'register' ? 'register' : 'login';
$error = '';

if (($_GET['login'] ?? '') === 'error') {
    $error = 'Invalid email or password.';
} elseif (($_GET['auth_error'] ?? '') === 'email_exists') {
    $error = 'That email is already registered.';
    $mode  = 'register';
} elseif (($_GET['auth_error'] ?? '') === 'invalid_input') {
    $error = 'Enter a valid name, email, and 6+ character password.';
    $mode  = 'register';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login / Sign Up — Coffee &amp; Bakery</title>
  <style>
    body { margin: 0; font-family: sans-serif; background: #faf6f1; color: #2c1e16; display: flex; min-height: 100vh; align-items: center; justify-content: center; }
    .card { background: #fff; border: 1px solid #e5d8c8; border-radius: 10px; padding: 2rem; width: 100%; max-width: 360px; }
    .tabs { display: flex; gap: 0.5rem; margin-bottom: 1rem; }
    .tabs a { flex: 1; text-align: center; padding: 0.5rem; text-decoration: none; border-radius: 6px; border: 1px solid #e5d8c8; color: #5c3a21; font-weight: 600; }
    .tabs a.active { background: #5c3a21; color: #fff; border-color: #5c3a21; }
    label { display: block; font-size: 0.85rem; font-weight: 600; margin-top: 0.75rem; }
    input { width: 100%; box-sizing: border-box; padding: 0.6rem; margin-top: 0.25rem; border: 1px solid #e5d8c8; border-radius: 6px; }
    button { width: 100%; margin-top: 1.25rem; padding: 0.7rem; background: #5c3a21; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
    .error { color: #b9382c; font-size: 0.9rem; margin-bottom: 0.5rem; }
  </style>
</head>
<body>
  <div class="card">
    <div class="tabs">
      <a href="auth.php?mode=login" class="<?= $mode === 'login' ? 'active' : '' ?>">Login</a>
      <a href="auth.php?mode=register" class="<?= $mode === 'register' ? 'active' : '' ?>">Sign Up</a>
    </div>

    <?php if ($error !== ''): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if ($mode === 'login'): ?>
      <form action="login.php" method="POST">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required />
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required />
        <button type="submit">Log In</button>
      </form>
    <?php else: ?>
      <form action="register.php" method="POST">
        <label for="name">Full Name</label>
        <input id="name" type="text" name="name" required />
        <label for="email">Email</label>
        <input id="email" type="email" name="email" required />
        <label for="password">Password (min 6 chars)</label>
        <input id="password" type="password" name="password" minlength="6" required />
        <button type="submit">Create Account</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>