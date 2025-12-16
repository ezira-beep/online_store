<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Online Computer Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="styles.css" rel="stylesheet">
</head>
<body>
<header class="bg-gradient-primary text-white py-3">
  <div class="container d-flex align-items-center justify-content-between">
    <a class="navbar-brand text-white fs-4 fw-bold" href="index.php">Computer Store</a>
    <nav>
      <ul class="nav">
        <li class="nav-item"><a class="nav-link text-white" href="products.php">Products</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="cart.php">Cart</a></li>
        <?php if (!empty($_SESSION['user_id'])): ?>
          <li class="nav-item"><a class="nav-link text-white" href="profile.php"><?= htmlspecialchars($_SESSION['user_name']) ?></a></li>
          <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link text-white" href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</header>
<main class="container my-4">