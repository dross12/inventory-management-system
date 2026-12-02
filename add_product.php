<?php
require_once "config/database.php";

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name"
)->fetchAll();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sku = trim($_POST['sku'] ?? '');
    $name = trim($_POST['product_name'] ?? '');
    $category = $_POST['category_id'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $cost = $_POST['cost_price'] ?? '';
    $selling = $_POST['selling_price'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $reorder = $_POST['reorder_level'] ?? '5';

    if (
        $sku === '' || $name === '' ||
        !is_numeric($cost) || !is_numeric($selling) ||
        !ctype_digit($quantity) || !ctype_digit($reorder) ||
        $cost < 0 || $selling < 0
    ) {
        $error = "Please enter valid product information.";
    } else {
        try {
            $sql = "INSERT INTO products
                    (sku, product_name, category_id, description,
                     cost_price, selling_price, quantity, reorder_level)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $sku,
                $name,
                $category === '' ? null : $category,
                $description,
                $cost,
                $selling,
                $quantity,
                $reorder
            ]);

            header("Location: products.php");
            exit;

        } catch (PDOException $e) {
            $error = "Could not save the product. Check that the SKU is unique and the category is valid.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">

    <h1>Add New Product</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="product-form">

        <label>SKU / Product Code</label>
        <input type="text" name="sku" required
               value="<?= htmlspecialchars($_POST['sku'] ?? '') ?>">

        <label>Product Name</label>
        <input type="text" name="product_name" required
               value="<?= htmlspecialchars($_POST['product_name'] ?? '') ?>">

        <label>Category</label>
        <select name="category_id">
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= (($_POST['category_id'] ?? '') == $category['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>

        <label>Cost Price</label>
        <input type="number" name="cost_price" step="0.01" min="0" required
               value="<?= htmlspecialchars($_POST['cost_price'] ?? '') ?>">

        <label>Selling Price</label>
        <input type="number" name="selling_price" step="0.01" min="0" required
               value="<?= htmlspecialchars($_POST['selling_price'] ?? '') ?>">

        <label>Quantity</label>
        <input type="number" name="quantity" min="0" required
               value="<?= htmlspecialchars($_POST['quantity'] ?? '0') ?>">

        <label>Reorder Level</label>
        <input type="number" name="reorder_level" min="0" value="5" required>

        <button type="submit" class="btn">Save Product</button>

        <a href="products.php">Cancel</a>

    </form>

</div>

</body>
</html>