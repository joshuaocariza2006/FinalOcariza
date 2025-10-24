<?php
include 'db_connect.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pw = $_POST['password'];

    if (strlen($username) < 3) {
        $message = 'Username must be at least 3 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email.';
    } elseif (strlen($pw) < 6) {
        $message = 'Password must be at least 6 characters.';
    } else {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $message = 'Email already registered.';
        } else {
            $ins = $conn->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $ins->bind_param('sss', $username, $email, $hash);
            if ($ins->execute()) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $message = 'Registration failed. Try again.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Sign up — CODETUTS</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body class="light">
  <main class="auth-wrap">
    <section class="card auth-card">
      <h1 class="brand">CODETUTS</h1>
      <p class="muted">Create an account</p>
      <form method="post" novalidate>
        <label class="field">Username
          <input name="username" required minlength="3" />
        </label>
        <label class="field">Email
          <input type="email" name="email" required />
        </label>
        <label class="field">Password
          <input type="password" name="password" required minlength="6" />
        </label>
        <div class="actions">
          <a href="login.php" class="link">Have an account?</a>
          <button class="btn" type="submit">Sign up</button>
        </div>
      </form>
      <?php if ($message): ?>
        <p class="msg"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>