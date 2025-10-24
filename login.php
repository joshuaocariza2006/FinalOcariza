<?php
include 'db_connect.php';
session_start();
$message = '';
if (isset($_GET['registered'])) {
    $message = 'Registration successful. Please log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pw = $_POST['password'];

    $stmt = $conn->prepare('SELECT id, username, password FROM users WHERE email = ? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($pw, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $message = 'Incorrect credentials.';
        }
    } else {
        $message = 'Incorrect credentials.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Login — Joshua Code</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body class="light">
  <main class="auth-wrap">
    <section class="card auth-card">
      <h1 class="brand">CODETUTS</h1>
      <p class="muted">Sign in to continue</p>
      <form method="post" novalidate>
        <label class="field">Email
          <input type="email" name="email" required />
        </label>
        <label class="field">Password
          <input type="password" name="password" required />
        </label>
        <div class="actions">
          <a href="register.php" class="link">Create account</a>
          <button class="btn" type="submit">Log in</button>
        </div>
      </form>
      <?php if ($message): ?>
        <p class="msg"><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>