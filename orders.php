<?php
session_start();
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger text-center'>You must be logged in to view your orders.</div>";
    include 'footer.php';
    exit;
}

$user_id = $_SESSION['user_id'];


$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="container my-5">
    <h2>Your Orders</h2>
    <hr>

    <?php if (empty($orders)): ?>

        <div class="alert alert-info text-center">
            You have no orders yet.
        </div>

    <?php else: ?>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>View</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= $order['id'] ?></td>
                    <td>$<?= number_format($order['total_price'], 2) ?></td>
                    <td><?= $order['order_date'] ?></td>
                    <td>
                        <a href="vieworder.php?id=<?= $order['id'] ?>" 
                           class="btn btn-sm btn-primary">
                           View
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
