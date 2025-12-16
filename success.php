<?php
session_start();
require 'db.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger text-center'>Invalid order.</div>";
    include 'footer.php';
    exit;
}

$order_id = $_GET['id'];
?>

<div class="container my-5 text-center">
    <h2>🎉 Order Successful!</h2>
    <p>Your order ID is <strong>#<?= htmlspecialchars($order_id) ?></strong>.</p>
    <a href="products.php" class="btn btn-primary mt-3">Continue Shopping</a>
</div>

<?php include 'footer.php'; ?>
