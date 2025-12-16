<?php
session_start();
require 'db.php';
include 'header.php';

if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger text-center'>You must be logged in to view your cart.</div>";
    include 'footer.php';
    exit;
}

$items = $_SESSION['cart'] ?? [];
$total = 0;
?>

<div class="container my-5">
    <h2>Your Shopping Cart</h2>
    <hr>

    <?php if (empty($items)): ?>

        <div class="alert alert-info text-center">
            Your cart is empty.
        </div>

    <?php else: ?>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="80">Image</th>
                    <th>Product</th>
                    <th width="120">Price</th>
                    <th width="120">Quantity</th>
                    <th width="120">Total</th>
                    <th width="80">Remove</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($items as $i): 
                $subtotal = $i['price'] * $i['quantity'];
                $total += $subtotal;
            ?>
                <tr>
                    <td>
                        <img src="images/products/<?= htmlspecialchars($i['image_url']) ?>"
                             class="img-fluid rounded"
                             style="height:70px; object-fit:cover;">
                    </td>

                    <td><?= htmlspecialchars($i['name']) ?></td>

                    <td>$<?= number_format($i['price'], 2) ?></td>

                    <td><?= $i['quantity'] ?></td>

                    <td>$<?= number_format($subtotal, 2) ?></td>

                    <td>
                        <a href="removefromcart.php?id=<?= $i['id'] ?>" 
                           class="btn btn-sm btn-danger">
                           X
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

        <div class="text-end">
            <h4>Total: <span class="text-success">$<?= number_format($total, 2) ?></span></h4>

            <a href="checkout.php" class="btn btn-primary btn-lg mt-3">
                Proceed to Checkout
            </a>
        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

