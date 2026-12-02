<?php
require_once "config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid product ID.");
}

$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    die("Product not found.");
}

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
    $reorder = $_POST['reorder_level'] ?? '';

    if (
        $sku === '' || $name === '' ||
        !is_numeric($cost) || !is_numeric($selling) ||
        !ctype_digit($quantity) || !ctype_digit($reorder) ||
        $cost < 0 || $selling < 0
    ) {
        $error = "Please enter valid product information.";
    } else {
        try {
            $sql = "UPDATE products SET
                    sku = ?,
                    product_name = ?,
                    category_id = ?,
                    description = ?,
                    cost_price = ?,
                    selling_price = ?,
                    quantity = ?,
                    reorder_level = ?
                    WHERE id = ?";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $sku,
                $name,
                $category === '' ? null : $category,
                $description,
                $cost,
                $selling,
                $quantity,
                $reorder,
                $id
            ]);

            header("Location: products.php");
            exit;

        } catch (PDOException $e) {
            $error = "Could not update the product. Check that the SKU is unique and the category is valid.";
        }
    }

    $product = array_merge($product, [
        'sku' => $sku,
        'product_name' => $name,
        'category_id' => $category,
        'description' => $description,
        'cost_price' => $cost,
        'selling_price' => $selling,
        'quantity' => $quantity,
        'reorder_level' => $reorder
    ]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="main-content">

    <h1>Edit Product</h1>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="product-form">

        <label>SKU</label>
        <input type="text" name="sku" required
               value="<?= htmlspecialchars($product['sku']) ?>">

        <label>Product Name</label>
        <input type="text" name="product_name" required
               value="<?= htmlspecialchars($product['product_name']) ?>">

        <label>Category</label>
        <select name="category_id">
            <option value="">Select Category</option>

            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['category_name']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

        <label>Cost Price</label>
        <input type="number" name="cost_price" step="0.01" min="0" required
               value="<?= htmlspecialchars($product['cost_price']) ?>">

        <label>Selling Price</label>
        <input type="number" name="selling_price" step="0.01" min="0" required
               value="<?= htmlspecialchars($product['selling_price']) ?>">

        <label>Quantity</label>
        <input type="number" name="quantity" min="0" required
               value="<?= htmlspecialchars($product['quantity']) ?>">

        <label>Reorder Level</label>
        <input type="number" name="reorder_level" min="0" required
               value="<?= htmlspecialchars($product['reorder_level']) ?>">

        <button type="submit" class="btn">Update Product</button>

        <a href="products.php">Cancel</a>

    </form>

</div>

</body>
</html>