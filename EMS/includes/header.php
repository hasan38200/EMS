<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>EMS - Usman Public School</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style> body { padding-top: 70px; } </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">UPS EMS</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navmenu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="billing.php">Billing</a></li>
        <li class="nav-item"><a class="nav-link" href="bills.php">Create Bill</a></li>
        <li class="nav-item"><a class="nav-link" href="campuses.php">Campuses</a></li>
        <li class="nav-item"><a class="nav-link" href="items.php">Items</a></li>
        <li class="nav-item"><a class="nav-link" href="reports.php">Reports</a></li>
        <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
      </ul>
      <div class="d-flex">
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="navbar-text text-light me-3">
            <?php
              echo isset($_SESSION['name']) && $_SESSION['name'] ? esc($_SESSION['name']) : (isset($_SESSION['email'])?esc($_SESSION['email']):'User');
            ?>
          </span>
          <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm" href="login.php">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="container">

