<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
$user = htmlspecialchars($_SESSION['username']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard — CODETUT</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body class="light">
  <nav class="top">
    <div class="container nav-inner">
      <div class="left">
        <div class="logo">CODETUT</div>
      </div>
      <div class="right">
        <span class="greet">Hi, <?= $user ?></span>
        <a href="logout.php" class="link">Logout</a>
      </div>
    </div>
  </nav>

  <main class="container">
    <header class="hero">
      <h1>Practical tutorialS to learn coding </h1>
      <p class="muted">One dashboard. Short, focused lessons to get you coding skill build up</p>
    </header>

    <section class="grid">
      <a href="tutorials/html_css.html" class="card btn-card" aria-label="Open HTML and CSS tutorial">
        <div class="card-inner">
          <h3>HTML & CSS</h3>
          <p class="muted">Structure and style static pages.</p>
          <button class="open-btn" aria-hidden="true">Open</button>
        </div>
      </a>

      <a href="tutorials/php_intro.html" class="card btn-card" aria-label="Open PHP tutorial">
        <div class="card-inner">
          <h3>PHP</h3>
          <p class="muted">Forms, server logic, and MySQL basics.</p>
          <button class="open-btn" aria-hidden="true">Open</button>
        </div>
      </a>

      <a href="tutorials/js_basics.html" class="card btn-card" aria-label="Open JavaScript tutorial">
        <div class="card-inner">
          <h3>JavaScript</h3>
          <p class="muted">Interactivity, DOM, and small scripts.</p>
          <button class="open-btn" aria-hidden="true">Open</button>
        </div>
      </a>

      <a href="tutorials/python_intro.html" class="card btn-card" aria-label="Open Python tutorial">
        <div class="card-inner">
          <h3>Python</h3>
          <p class="muted">Scripting and automation tasks.</p>
          <button class="open-btn" aria-hidden="true">Open</button>
        </div>
      </a>

      <a href="tutorials/git_basics.html" class="card btn-card" aria-label="Open Git tutorial">
        <div class="card-inner">
          <h3>Git</h3>
          <p class="muted">Version control essentials.</p>
          <button class="open-btn" aria-hidden="true">Open</button>
        </div>
      </a>
    </section>

    <footer class="footer">
      <p class="muted">CODETUT • Code with ease and practice/p>
    </footer>
  </main>
</body>
</html>