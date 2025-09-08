<?php
session_start();
require_once 'includes/Storage.php';
$storage = new Storage();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $storage->findUser(['id' => $_SESSION['user']['id']]);

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - PostApocaliptIK Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="includes/styles.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">PostApocaliptIK Shop</a>
            <div class="navbar-nav">
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link" href="cart.php">Cart</a>
                <a class="nav-link" href="logout.php">Logout</a>
                <?php if ($_SESSION['user']['admin']): ?>
                    <a class="nav-link" href="add_product.php">Add New Item</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Welcome, Test User!</h1>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <h3>Your Purchases</h3>
        <?php if (empty($user['purchases'])): ?>
            <p>No purchases yet.</p>
        <?php else: ?>
            <ul class="list-group">
                <?php foreach ($user['purchases'] as $purchase): ?>
                    <li class="list-group-item">
                        <?php echo htmlspecialchars($purchase['product']); ?> - <?php echo $purchase['quantity']; ?> units on <?php echo htmlspecialchars($purchase['date']); ?>
                    </li>
                <?php endforeach; ?>
            </ul>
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