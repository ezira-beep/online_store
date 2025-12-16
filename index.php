<?php
require 'db.php';
include 'header.php';

// Fetch featured products
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$featured = $stmt->fetchAll();
?>

<section class="hero py-5 text-center">
  <div class="container">
    <h1 class="display-6 mb-3">Fast. Reliable. Affordable computers.</h1>
    <p class="lead mb-4">Shop laptops, desktops, components and accessories — built for performance.</p>
    <a href="products.php" class="btn btn-lg btn-primary">Shop Now</a>
  </div>
</section>

<section class="container mt-5">
  <h3 class="mb-4">Featured</h3>
  <div class="row">
    <?php foreach ($featured as $p): ?>
      <div class="col-md-3 mb-4">
        <div class="card card-product h-100">
          <img src="images/products/<?= htmlspecialchars($p['image'] ?? 'default1.jpg') ?>" class="card-img-top" style="height:180px;object-fit:cover">
          <div class="card-body d-flex flex-column">
            <div class="mb-2 product-title"><?= htmlspecialchars($p['name']) ?></div>
            <div class="mt-auto d-flex justify-content-between align-items-center">
              <div class="price">$<?= number_format($p['price'],2) ?></div>
              <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">View</a>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php include 'footer.php'; ?>