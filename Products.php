<?php
require_once "config/database.php";

$sql = "SELECT products.*, categories.category_name
        FROM products
        LEFT JOIN categories ON products.category_id = categories.id
        ORDER BY products.id DESC";

$products = $conn->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="sidebar">
    <h2>Inventory System</h2>
    <a href="index.php">Dashboard</a>
    <a href="products.php" class="active">Products</a>
    <a href="categories.php">Categories</a>
    <a href="stock.php">Stock Management</a>
    <a href="reports.php">Reports</a>
</div>

<div class="main-content">

    <header>
        <h1>Product Management</h1>
        <p>Manage all your inventory products.</p>
    </header>

    <a href="add_product.php" class="btn">+ Add New Product</a>

    <section class="table-section">

        <h2>Product List</h2>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>SKU</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Cost Price</th>
                    <th>Selling Price</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($products) > 0): ?>

                    <?php foreach ($products as $product): ?>

                        <tr>
                            <td><?= $product['id'] ?></td>
                            <td><?= htmlspecialchars($product['sku']) ?></td>
                            <td><?= htmlspecialchars($product['product_name']) ?></td>
                            <td><?= htmlspecialchars($product['category_name'] ?? 'Uncategorized') ?></td>
                            <td>$<?= number_format($product['cost_price'], 2) ?></td>
                            <td>$<?= number_format($product['selling_price'], 2) ?></td>
                            <td><?= $product['quantity'] ?></td>

                            <td>
                                <a href="edit_product.php?id=<?= $product['id'] ?>" class="edit-btn">Edit</a>

                                <form action="delete_product.php" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Are you sure you want to delete this product?');">
                                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8">No products have been added yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </section>

</div>

</body>
</html>