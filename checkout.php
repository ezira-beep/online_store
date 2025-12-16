<?php
session_start();
require 'db.php';
include 'header.php';

// User must be logged in
if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-danger text-center'>You must be logged in to checkout.</div>";
    include 'footer.php';
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    echo "<div class='alert alert-info text-center'>Your cart is empty.</div>";
    include 'footer.php';
    exit;
}

$total = 0;
foreach ($cart as $i) {
    $total += $i['price'] * $i['quantity'];
}

if (isset($_POST['place_order'])) {

    $user_id  = $_SESSION['user_id'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $address  = $_POST['address'];
    $phone    = $_POST['phone'];

    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, total_price, name, email, address, phone)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $total, $name, $email, $address, $phone]);

    $order_id = $pdo->lastInsertId();

    $stmt2 = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)
    ");

    foreach ($cart as $item) {
        $stmt2->execute([
            $order_id,
            $item['id'],
            $item['quantity'],
            $item['price']
        ]);
    }

    
    unset($_SESSION['cart']);

    header("Location: success.php?id=" . $order_id);
    exit;
}
?>

<div class="container my-5">
    <h2>Checkout</h2>
    <hr>

    <div class="row">
        
     
        <div class="col-md-6">
            <h4>Billing Details</h4>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" required class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" required class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" required class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Delivery Address</label>
                    <textarea name="address" required class="form-control"></textarea>
                </div>

                <button type="submit" name="place_order" class="btn btn-success btn-lg w-100">
                    Place Order
                </button>
            </form>
        </div>

        <div class="col-md-6">
            <h4>Your Order</h4>

            <ul class="list-group mb-3">

                <?php foreach ($cart as $item): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <div><?= $item['name'] ?> (x<?= $item['quantity'] ?>)</div>
                        <div>$<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                    </li>
                <?php endforeach; ?>

                <li class="list-group-item d-flex justify-content-between fw-bold">
                    <span>Total:</span>
                    <span>$<?= number_format($total, 2) ?></span>
                </li>

            </ul>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
