<?php
declare(strict_types=1);
require_once __DIR__ . '/session.php';
$user = current_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bug Tracker</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/bug_tracker/assets/css/app.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="/bug_tracker/public/index.php">Bug Tracker</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if ($user): ?>
          <li class="nav-item"><a class="nav-link" href="/bug_tracker/public/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/bug_tracker/public/projects.php">Projects</a></li>
          <li class="nav-item"><a class="nav-link" href="/bug_tracker/public/bugs.php">Bugs</a></li>
          <li class="nav-item"><a class="nav-link" href="/bug_tracker/public/reports.php">Reports</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if ($user): ?>
          <li class="nav-item"><span class="navbar-text me-2">Hello, <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['role']) ?>)</span></li>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="/bug_tracker/public/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="btn btn-outline-light btn-sm" href="/bug_tracker/public/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
  </nav>
  <main class="container py-4">


