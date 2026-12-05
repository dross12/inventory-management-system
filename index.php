<?php

require_once "bootstrap.php";

require_login();

$pageTitle = "Dashboard";

$totalProducts = $conn->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalCategories = $conn->query(
    "SELECT COUNT(*) FROM categories"
)->fetchColumn();

$lowStock = $conn->query(
    "SELECT COUNT(*) FROM products
     WHERE quantity <= reorder_level"
)->fetchColumn();

$totalUnits = $conn->query(
    "SELECT COALESCE(SUM(quantity), 0) FROM products"
)->fetchColumn();

$inventoryValue = $conn->query(
    "SELECT COALESCE(SUM(quantity * cost_price), 0)
     FROM products"
)->fetchColumn();

$recent = $conn->query(
    "SELECT sm.*, p.product_name
     FROM stock_movements sm
     JOIN products p ON p.id = sm.product_id
     ORDER BY sm.movement_date DESC
     LIMIT 7"
)->fetchAll();

require "includes/header.php";
?>

<div class="grid stats">

    <div class="stat">
        <div class="stat-top">Total Products</div>
        <strong><?= $totalProducts ?></strong>
        <small>Products registered</small>
    </div>

    <div class="stat">
        <div class="stat-top">Categories</div>
        <strong><?= $totalCategories ?></strong>
        <small>Product categories</small>
    </div>

    <div class="stat">
        <div class="stat-top">Low Stock</div>
        <strong><?= $lowStock ?></strong>
        <small>Products requiring attention</small>
    </div>

    <div class="stat">
        <div class="stat-top">Inventory Value</div>
        <strong><?= money($inventoryValue) ?></strong>
        <small><?= $totalUnits ?> units in stock</small>
    </div>

</div>

<div class="panel">

    <div class="panel-head">
        <h2>Recent Stock Activity</h2>
        <a href="movements.php">View History</a>
    </div>

    <div class="table-wrap">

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

                <?php foreach ($recent as $r): ?>

                    <tr>

                        <td><?= e($r["product_name"]) ?></td>

                        <td><?= e($r["movement_type"]) ?></td>

                        <td><?= (int)$r["quantity"] ?></td>

                        <td><?= e($r["movement_date"]) ?></td>

                    </tr>

                <?php endforeach; ?>

                <?php if (!$recent): ?>

                    <tr>
                        <td colspan="4" class="empty">
                            No stock activity recorded.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<div class="panel">

    <h2>Quick Actions</h2>

    <br>

    <div class="actions">

        <a href="product_form.php" class="btn">
            Add Product
        </a>

        <a href="stock.php" class="btn secondary">
            Manage Stock
        </a>

        <a href="categories.php" class="btn secondary">
            Categories
        </a>

        <a href="reports.php" class="btn secondary">
            Reports
        </a>

    </div>

</div>

<?php require "includes/footer.php"; ?>