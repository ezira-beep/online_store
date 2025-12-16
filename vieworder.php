<?php
session_start();
require 'db.php';
include 'header.php';

if (!isset($_GET['id'])) {
    echo "<div class='alert alert-danger'>Invalid order.</div>";
    include 'footer.php';
    exit;
}

$order_id = intval($_GET['id']);

// Order info
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<div class='alert alert-danger'>Order not found.</div>";
    include 'footer.php';
    exit;
}

// Order items
$stmt_items = $pdo->prepare("
    SELECT oi.quantity, oi.price, p.name, p.image_url
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE order_id = ?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();
?>

<div class="container my-5">
    <h2>Order #<?= $order['id'] ?></h2>
    <p class="text-muted">Placed: <?= $order['order_date'] ?></p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th width="80">Image</th>
                <th>Product</th>
                <th width="80">Qty</th>
                <th width="120">Price</th>
                <th width="120">Total</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($items as $i): 
            $subtotal = $i['price'] * $i['quantity'];
        ?>
        <tr>
            <td><img src="images/products/<?= htmlspecialchars($i['image_url']) ?>" style="height:70px"></td>
            <td><?= htmlspecialchars($i['name']) ?></td>
            <td><?= $i['quantity'] ?></td>
            <td>$<?= number_format($i['price'], 2) ?></td>
            <td>$<?= number_format($subtotal, 2) ?></td>
        </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

    <h4>Total: $<?= number_format($order['total_price'], 2) ?></h4>

    <a href="orders.php" class="btn btn-secondary mt-3">Back to Orders</a>
</div>

<?php include 'footer.php'; ?>
