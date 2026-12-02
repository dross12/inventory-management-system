<?php

require_once "includes/bootstrap.php";

require_login();

$pageTitle = "Products";

$search = trim($_GET["search"] ?? "");

$sql = "
    SELECT p.*, c.category_name
    FROM products p
    LEFT JOIN categories c ON c.id = p.category_id
    WHERE p.product_name LIKE ?
       OR p.sku LIKE ?
    ORDER BY p.id DESC
";

$stmt = $conn->prepare($sql);

$stmt->execute([
    "%$search%",
    "%$search%"
]);

$products = $stmt->fetchAll();

require "includes/header.php";
?>

<div class="panel">

    <div class="panel-head">

        <h2>Product List</h2>

        <a href="product_form.php" class="btn">
            + Add Product
        </a>

    </div>

    <form method="GET" class="toolbar">

        <input
            type="text"
            name="search"
            placeholder="Search products..."
            value="<?= e($search) ?>"
        >

        <button class="btn secondary">Search</button>

    </form>

    <div class="table-wrap">

        <table>

            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Cost</th>
                    <th>Selling Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($products as $p): ?>

                    <tr>

                        <td><?= e($p["sku"]) ?></td>

                        <td><?= e($p["product_name"]) ?></td>

                        <td>
                            <?= e($p["category_name"] ?? "Uncategorized") ?>
                        </td>

                        <td><?= money($p["cost_price"]) ?></td>

                        <td><?= money($p["selling_price"]) ?></td>

                        <td><?= (int)$p["quantity"] ?></td>

                        <td>
                            <?php if ($p["quantity"] <= $p["reorder_level"]): ?>
                                <span class="badge red">Low Stock</span>
                            <?php else: ?>
                                <span class="badge green">In Stock</span>
                            <?php endif; ?>
                        </td>

                        <td>

                            <div class="actions">

                                <a class="btn small secondary"
                                   href="product_form.php?id=<?= $p["id"] ?>">
                                    Edit
                                </a>

                                <?php if ($_SESSION["role"] === "admin"): ?>

                                    <form method="POST"
                                          action="product_delete.php"
                                          data-confirm="Delete this product?">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?= e(csrf_token()) ?>">

                                        <input type="hidden"
                                               name="id"
                                               value="<?= $p["id"] ?>">

                                        <button class="btn small danger">
                                            Delete
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (!$products): ?>

                    <tr>
                        <td colspan="8" class="empty">
                            No products found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require "includes/footer.php"; ?>