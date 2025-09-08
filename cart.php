<?php
session_start();
require_once 'includes/Storage.php';
$storage = new Storage();


if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// handling adding to cart (without updating storage yet)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add' && isset($_POST['id'], $_POST['quantity']) && isset($_SESSION['user'])) {
    $id = $_POST['id'];
    $quantity = (int)$_POST['quantity'];
    $product = $storage->findById($id);

    if ($product && $quantity > 0 && $quantity <= $product['stock']) {
        // Update session cart
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $quantity;
        } else {
            $_SESSION['cart'][$id] = $quantity;
        }
    }
    header('Location: cart.php');
    exit;
}

// clculating cart items and totals
$cartItems = [];
$totalPrice = 0;
foreach ($_SESSION['cart'] as $id => $quantity) {
    $product = $storage->findById($id);
    if ($product) {
        $subtotal = $product['price'] * $quantity;
        $totalPrice += $subtotal;
        $cartItems[] = [
            'id' => $id,
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - PostApocaliptIK Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="includes/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">PostApocaliptIK Shop</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="cart.php">Cart</a>
                <a class="nav-link" href="profile.php">Profile</a>
                <?php if (isset($_SESSION['user'])): ?>
                    <a class="nav-link" href="logout.php">Logout</a>
                    <?php if ($_SESSION['user']['admin']): ?>
                        <a class="nav-link" href="add_product.php">Add New Item</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a class="nav-link" href="login.php">Login</a>
                    <a class="nav-link" href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Your Cart</h1>
        <?php if (empty($cartItems)): ?>
            <p>Your cart is empty.</p>
        <?php else: ?>
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Price (HUF)</th>
                        <th>Quantity</th>
                        <th>Subtotal (HUF)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><?php echo htmlspecialchars((string)$item['price']); ?></td>
                            <td><?php echo htmlspecialchars((string)$item['quantity']); ?></td>
                            <td><?php echo htmlspecialchars((string)$item['subtotal']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total:</strong></td>
                        <td><strong><?php echo htmlspecialchars((string)$totalPrice); ?> HUF</strong></td>
                    </tr>
                </tfoot>
            </table>
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        <?php endif; ?>
    </div>

    <div class="container mt-4">
        <footer>
            <p>© 2025 PostApocaliptIK Shop</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>