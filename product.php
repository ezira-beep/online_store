<?php
require 'db.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>No product selected.</div>";
    include 'footer.php';
    exit;
}

$id = $_GET['id'];

// Get product from DB
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='alert alert-danger'>Product not found.</div>";
    include 'footer.php';
    exit;
}
?>

<div class="container my-5">
    <div class="row">
        
        <!-- Product Image -->
        <div class="col-md-5">
            <img src="images/products/<?= htmlspecialchars($product['image_url'] ?? 'default1.jpg') ?>" 
                 class="img-fluid rounded" 
                 style="max-height: 350px; object-fit: cover;">
        </div>

        <!-- Product Info -->
        <div class="col-md-7">
            <h2><?= htmlspecialchars($product['name']) ?></h2>

            <p class="text-muted mb-1">
                Category: <?= htmlspecialchars($product['category'] ?? '—') ?>
            </p>

            <h3 class="text-success mb-3">
                $<?= number_format($product['price'], 2) ?>
            </h3>

            <p><?= nl2br(htmlspecialchars($product['description'] ?? "No description available.")) ?></p>

            <!-- ⭐ FIXED Add to Cart Button -->
           <a href="add_to_cart.php?id=<?= $p['id'] ?>" 
   class="btn btn-success btn-sm w-100">
    Add to Cart
</a>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
