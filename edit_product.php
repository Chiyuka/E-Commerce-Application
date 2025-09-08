<?php
session_start();
require_once 'includes/Storage.php';
$storage = new Storage();
$errors = [];

if (!isset($_SESSION['user']) || !$_SESSION['user']['admin']) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'] ?? '';
$product = $storage->findById($id);

if (!$product) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = filter_var($_POST['price'] ?? 0, FILTER_VALIDATE_INT);
    $category = trim($_POST['category'] ?? '');
    $stock = filter_var($_POST['stock'] ?? 0, FILTER_VALIDATE_INT);
    $image = trim($_POST['image'] ?? '');

    if (empty($name) || empty($description) || $price === false || $price <= 0 || empty($category) || $stock === false || $stock < 0 || empty($image)) {
        $errors[] = 'All fields are required and must be valid (price and stock must be positive integers)';
    } else {
        $storage->update($id, [
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'category' => $category,
            'stock' => $stock,
            'image' => $image,
            'buyers' => $product['buyers']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - PostApocaliptIK Shop</title>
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
                <a class="nav-link" href="add_product.php">Add New Item</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Edit Product</h1>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="POST" novalidate>
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" class="form-control"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="price" class="form-label">Price (HUF)</label>
                <input type="number" name="price" id="price" class="form-control" value="<?php echo htmlspecialchars($product['price']); ?>" min="1">
            </div>
            <div class="mb-3">
                <label for="category" class="form-label">Category</label>
                <input type="text" name="category" id="category" class="form-control" value="<?php echo htmlspecialchars($product['category']); ?>">
            </div>
            <div class="mb-3">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" name="stock" id="stock" class="form-control" value="<?php echo htmlspecialchars($product['stock']); ?>" min="0">
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image Filename</label>
                <input type="text" name="image" id="image" class="form-control" value="<?php echo htmlspecialchars($product['image']); ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>