<?php
session_start();
require_once 'includes/Storage.php';
$storage = new Storage();
$products = $storage->getProducts();
$errors = [];

//filtering
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$minPrice = isset($_GET['minPrice']) && $_GET['minPrice'] !== '' ? (int)$_GET['minPrice'] : 0;
$maxPrice = isset($_GET['maxPrice']) && $_GET['maxPrice'] !== '' ? (int)$_GET['maxPrice'] : 0;

$filteredProducts = $products;
if ($category !== '') {
    $filteredProducts = $storage->findAll(['category' => $category]);
}

// validating minPrice and maxPrice
if ($minPrice > $maxPrice && ($minPrice !== 0 || $maxPrice !== 0)) {
    $errors[] = 'Invalid min max: Minimum price cannot be greater than maximum price.';
    $filteredProducts = [];
} elseif ($minPrice !== 0 || $maxPrice !== 0) {
    $filteredProducts = array_filter($filteredProducts, function($product) use ($minPrice, $maxPrice) {
        if (!isset($product['price'])) {
            error_log("Invalid product: " . json_encode($product));
            return false;
        }
        return $product['price'] >= $minPrice && $product['price'] <= $maxPrice;
    });
}

$categories = array_unique(array_filter(array_column($products, 'category')));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PostApocaliptIK Shop</title>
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
        <h1>Survival Gear</h1>
        <form class="row g-3 mb-4" method="GET">
            <div class="col-md-4">
                <label for="category" class="form-label">Category</label>
                <select name="category" id="category" class="form-select">
                    <option value="">All</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $category === $cat ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="minPrice" class="form-label">Min Price (HUF)</label>
                <input type="number" name="minPrice" id="minPrice" class="form-control" value="<?php echo $minPrice !== 0 ? htmlspecialchars((string)$minPrice) : ''; ?>" min="0">
            </div>
            <div class="col-md-3">
                <label for="maxPrice" class="form-label">Max Price (HUF)</label>
                <input type="number" name="maxPrice" id="maxPrice" class="form-control" value="<?php echo $maxPrice !== 0 ? htmlspecialchars((string)$maxPrice) : ''; ?>" min="0">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary mt-4">Filter</button>
            </div>
        </form>

        <?php if (isset($_GET['message']) && $_GET['message'] === 'checkout_success'): ?>
            <div class="alert alert-success">
                <p>Checkout successful! Thank you for your purchase.</p>
            </div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'cart_empty'): ?>
            <div class="alert alert-danger">
                <p>Your cart is empty or you need to log in to proceed with checkout.</p>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error']) && $_GET['error'] === 'product_not_found'): ?>
            <div class="alert alert-danger">
                <p>Product not found. Please ensure the product exists.</p>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <?php if (empty($filteredProducts)): ?>
                <p>No products match your filter criteria.</p>
            <?php else: ?>
                <?php foreach ($filteredProducts as $id => $product): ?>
                    <?php if (isset($product['image'], $product['name'], $product['price'], $product['stock'])): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card card-custom">
                                <div class="card-img-container">
                                    <img src="images/<?php echo htmlspecialchars($product['image'] ?? ''); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name'] ?? ''); ?>">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text">Price: <?php echo htmlspecialchars((string)$product['price']); ?> HUF</p>
                                    <p class="card-text">Stock: <?php echo $product['stock']; ?></p>
                                    <a href="product.php?id=<?php echo htmlspecialchars($id); ?>" class="btn btn-view">View Details</a>
                                    <?php if (isset($_SESSION['user']) && $product['stock'] > 0): ?>
                                        <button class="btn btn-cart toggle-quantity" data-product-id="<?php echo htmlspecialchars($id); ?>">Add to Cart</button>
                                        <div class="quantity-form" id="quantity-form-<?php echo htmlspecialchars($id); ?>">
                                            <form method="POST" action="cart.php">
                                                <input type="hidden" name="action" value="add">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                                                <div class="mb-3">
                                                    <label for="quantity-<?php echo htmlspecialchars($id); ?>" class="form-label">Quantity</label>
                                                    <input type="number" name="quantity" id="quantity-<?php echo htmlspecialchars($id); ?>" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                                </div>
                                                <button type="submit" class="btn btn-primary">Add to Cart</button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                    <?php if (isset($_SESSION['user']) && $_SESSION['user']['admin']): ?>
                                        <a href="edit_product.php?id=<?php echo htmlspecialchars($id); ?>" class="btn btn-edit">Edit Item</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-quantity').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const formContainer = document.getElementById(`quantity-form-${productId}`);
                if (formContainer.style.display === 'block') {
                    formContainer.style.display = 'none';
                    this.style.display = 'block';
                } else {
                    // Hide all other forms
                    document.querySelectorAll('.quantity-form').forEach(form => {
                        form.style.display = 'none';
                    });
                    document.querySelectorAll('.toggle-quantity').forEach(btn => {
                        btn.style.display = 'block';
                    });
                    formContainer.style.display = 'block';
                    this.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>