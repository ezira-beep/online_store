<?php
session_start();

if (!isset($_GET['id'])) {
    header("Location: cart.php");
    exit;
}

$product_id = intval($_GET['id']);

// Remove the item from the SESSION cart
if (isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
}

header("Location: cart.php");
exit;
?>

