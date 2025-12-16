<?php
require 'db.php';
include 'header.php';

// Optional category filter
$category = $_GET['category'] ?? null;
if ($category) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? ORDER BY id DESC");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
}
$products = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Products</h2>
  <form method="get" class="d-flex">
    <select name="category" class="form-select me-2">
      <option value="">All categories</option>
      <option value="laptops">Laptops</option>
      <option value="desktops">Desktops</option>
      <option value="accessories">Accessories</option>
    </select>
    <button class="btn btn-outline-secondary">Filter</button>
  </form>
</div>

<div class="row">
  <?php foreach ($products as $p): ?>
    <div class="col-md-3 mb-4">
      <div class="card card-product h-100">

        <img src="<?= htmlspecialchars($p['image_url']) ?>"> 
         

        <div class="card-body d-flex flex-column">

          <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>

          <p class="mb-2 small text-muted">
            Category: <?= htmlspecialchars($p['category'] ?? '—') ?>
          </p>

          <div class="mt-auto">

            <div class="d-flex justify-content-between align-items-center mb-2">
              <div class="price">$<?= number_format($p['price'], 2) ?></div>
              <a href="product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">View</a>
            </div>

            <a href="add_to_cart.php?id=<?= $p['id'] ?>" 
   class="btn btn-success btn-sm w-100">
    Add to Cart
</a>


          </div>

        </div>

      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>

