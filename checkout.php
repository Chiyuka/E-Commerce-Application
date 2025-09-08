<?php
session_start();
require_once 'includes/Storage.php';
$storage = new Storage();

if (!isset($_SESSION['user']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: index.php?error=cart_empty');
    exit;
}

// Process each item in the cart
foreach ($_SESSION['cart'] as $id => $quantity) {
    $product = $storage->findById($id);
    if ($product && $quantity > 0 && $quantity <= $product['stock']) {
        $storage->addPurchase($_SESSION['user']['id'], $id, $quantity);
    }
}

// Clear the cart
unset($_SESSION['cart']);

header('Location: index.php?message=checkout_success');
exit;
?>