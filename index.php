<?php
require_once "config/database.php";

// Total products
$totalProducts = $conn->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

// Total categories
$totalCategories = $conn->query(
    "SELECT COUNT(*) FROM categories"
)->fetchColumn();

// Low stock products
$lowStock = $conn->query(
    "SELECT COUNT(*) FROM products
     WHERE quantity <= reorder_level"
)->fetchColumn();

// Total inventory value
$inventoryValue = $conn->query(
    "SELECT SUM(quantity * cost_price) FROM products"
)->fetchColumn();

$inventoryValue = $inventoryValue ?? 0;

// Recent stock movements
$movements = $conn->query(
    "SELECT stock_movements.*, products.product_name
     FROM stock_movements
     JOIN products ON stock_movements.product_id = products.id
     ORDER BY movement_date DESC
     LIMIT 5"
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inventory Management Dashboard</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="sidebar">
    <h2>Inventory System</h2>

    <a href="index.php" class="active">Dashboard</a>
    <a href="products.php">Products</a>
    <a href="categories.php">Categories</a>
    <a href="stock.php">Stock Management</a>
    <a href="reports.php">Reports</a>
</div>

<div class="main-content">

    <header>
        <h1>Dashboard</h1>
        <p>Welcome to your Inventory Management System.</p>
    </header>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Products</h3>
            <p><?= $totalProducts ?></p>
        </div>

        <div class="card">
            <h3>Total Categories</h3>
            <p><?= $totalCategories ?></p>
        </div>

        <div class="card">
            <h3>Low Stock Products</h3>
            <p><?= $lowStock ?></p>
        </div>

        <div class="card">
            <h3>Inventory Value</h3>
            <p>$<?= number_format($inventoryValue, 2) ?></p>
        </div>

    </div>

    <section class="table-section">

        <h2>Recent Stock Movements</h2>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Movement</th>
                    <th>Quantity</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($movements) > 0): ?>

                    <?php foreach ($movements as $movement): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($movement['product_name']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($movement['movement_type']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($movement['quantity']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($movement['movement_date']) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">No stock movements recorded yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </section>

</div>

</body>
</html>