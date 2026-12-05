<?php

require_once "bootstrap.php";

require_login();

$pageTitle = "Reports";

$summary = $conn->query(
    "SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(quantity),0) AS total_units,
        COALESCE(SUM(quantity * cost_price),0) AS inventory_value,
        COALESCE(SUM(quantity * selling_price),0) AS retail_value
     FROM products"
)->fetch();

$lowStock = $conn->query(
    "SELECT p.*, c.category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.quantity <= p.reorder_level
     ORDER BY p.quantity"
)->fetchAll();

$categories = $conn->query(
    "SELECT
        COALESCE(c.category_name,'Uncategorized') AS category_name,
        COUNT(p.id) AS total_products,
        COALESCE(SUM(p.quantity),0) AS total_units
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     GROUP BY c.id, c.category_name"
)->fetchAll();

require "includes/header.php";
?>

<section class="panel">

    <div class="panel-head">

        <h2>Inventory Overview</h2>

        <button class="btn secondary"
                onclick="window.print()">
            Print Report
        </button>

    </div>

    <div class="report-summary">

        <div>
            <span class="muted">Products</span>
            <strong><?= $summary["total_products"] ?></strong>
        </div>

        <div>
            <span class="muted">Total Units</span>
            <strong><?= $summary["total_units"] ?></strong>
        </div>

        <div>
            <span class="muted">Cost Value</span>
            <strong><?= money($summary["inventory_value"]) ?></strong>
        </div>

        <div>
            <span class="muted">Retail Value</span>
            <strong><?= money($summary["retail_value"]) ?></strong>
        </div>

    </div>

</section>

<section class="panel">

    <h2>Inventory by Category</h2>

    <br>

    <table>

        <thead>
            <tr>
                <th>Category</th>
                <th>Products</th>
                <th>Units</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($categories as $c): ?>

                <tr>
                    <td><?= e($c["category_name"]) ?></td>
                    <td><?= $c["total_products"] ?></td>
                    <td><?= $c["total_units"] ?></td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</section>

<section class="panel">

    <h2>Low Stock Report</h2>

    <br>

    <table>

        <thead>
            <tr>
                <th>SKU</th>
                <th>Product</th>
                <th>Category</th>
                <th>Available</th>
                <th>Reorder Level</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($lowStock as $p): ?>

                <tr>
                    <td><?= e($p["sku"]) ?></td>
                    <td><?= e($p["product_name"]) ?></td>
                    <td><?= e($p["category_name"] ?? "Uncategorized") ?></td>
                    <td><?= $p["quantity"] ?></td>
                    <td><?= $p["reorder_level"] ?></td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</section>

<?php require "includes/footer.php"; ?>