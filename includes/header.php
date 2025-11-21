<?php
// includes/header.php
require_once __DIR__.'/db_connect.php';
require_once __DIR__.'/functions.php';
$csrf = generate_csrf();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Student Help Forum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="/index.php">Student Help Forum</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/index.php">Home</a></li>
        <?php if(is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link" href="/pages/posts/add_post.php">Add Post</a></li>
          <li class="nav-item"><a class="nav-link" href="/pages/contact/contact.php">Contact</a></li>
          <?php if(is_admin()): ?>
            <li class="nav-item"><a class="nav-link" href="/admin/dashboard.php">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item"><a class="nav-link" href="#">Welcome, <?= e($_SESSION['username']) ?></a></li>
          <li class="nav-item"><a class="nav-link" href="/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="/pages/auth/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="/pages/auth/register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
