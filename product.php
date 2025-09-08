<?php
session_start();
require_once 'includes/Storage.php';
$storage = new Storage();
$id = isset($_GET['id']) ? $_GET['id'] : '';

$product = $storage->findById($id);

if (!$product) {
    error_log("Product not found for ID: " . $id);
    header('Location: index.php?error=product_not_found');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - PostApocaliptIK Shop</title>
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
        <div class="row product-container">
            <div class="col-md-6">
                <div class="product-img-container">
                    <img src="images/<?php echo htmlspecialchars($product['image']); ?>" class="product-image" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
            </div>
            <div class="col-md-6">
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                <p><?php echo htmlspecialchars($product['description']); ?></p>
                <p><strong>Price:</strong> <?php echo htmlspecialchars((string)$product['price']); ?> HUF</p>
                <p><strong>Stock:</strong> <?php echo $product['stock'] > 0 ? $product['stock'] . ' pcs' : '<span class="text-danger">Out of Stock</span>'; ?></p>
                <?php if (isset($_SESSION['user'])): ?>
                    <?php
                    $username = $_SESSION['user']['username'];
                    $isAdmin = $_SESSION['user']['admin'];
                    $userPurchases = array_filter($product['buyers'], function($buyer) use ($username) {
                        return $buyer['username'] === $username;
                    });
                    usort($userPurchases, function($a, $b) {
                        return strtotime($b['date']) - strtotime($a['date']);
                    });
                    ?>
                    <?php if (!empty($userPurchases)): ?>
                        <h3 class="mt-4">Your Purchase History</h3>
                        <div class="purchase-history">
                            <ul class="list-group">
                                <?php foreach ($userPurchases as $purchase): ?>
                                    <li class="list-group-item">
                                        <?php echo htmlspecialchars($purchase['username']); ?> - <?php echo $purchase['quantity']; ?> pcs - <?php echo htmlspecialchars($purchase['date']); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if ($isAdmin): ?>
                        <h3 class="mt-4">All Purchases</h3>
                        <div class="purchase-history">
                            <?php
                            $allPurchases = $product['buyers'];
                            usort($allPurchases, function($a, $b) {
                                return strtotime($b['date']) - strtotime($a['date']);
                            });
                            ?>
                            <?php if (empty($allPurchases)): ?>
                                <p>No purchases yet.</p>
                            <?php else: ?>
                                <ul class="list-group">
                                    <?php foreach ($allPurchases as $purchase): ?>
                                        <li class="list-group-item">
                                            <?php echo htmlspecialchars($purchase['username']); ?> - <?php echo $purchase['quantity']; ?> pcs - <?php echo htmlspecialchars($purchase['date']); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if (isset($_SESSION['user']) && $_SESSION['user']['admin']): ?>
                    <a href="edit_product.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-edit">Edit Item</a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <footer>
            <p>© 2025 PostApocaliptIK Shop</p>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>