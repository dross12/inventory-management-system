<?php

require_once "includes/bootstrap.php";

require_login();

$id = (int)($_GET["id"] ?? 0);

$product = [
    "sku" => "",
    "product_name" => "",
    "category_id" => "",
    "description" => "",
    "cost_price" => "0",
    "selling_price" => "0",
    "reorder_level" => "5"
];

if ($id > 0) {

    $stmt = $conn->prepare(
        "SELECT * FROM products WHERE id = ?"
    );

    $stmt->execute([$id]);

    $found = $stmt->fetch();

    if (!$found) {
        flash("error", "Product not found.");
        redirect("products.php");
    }

    $product = $found;
}

$categories = $conn->query(
    "SELECT * FROM categories ORDER BY category_name"
)->fetchAll();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $sku = trim($_POST["sku"] ?? "");
    $name = trim($_POST["product_name"] ?? "");
    $category = $_POST["category_id"] ?? "";
    $description = trim($_POST["description"] ?? "");
    $cost = $_POST["cost_price"] ?? "";
    $selling = $_POST["selling_price"] ?? "";
    $reorder = $_POST["reorder_level"] ?? "";

    if (
        $sku === "" ||
        $name === "" ||
        !is_numeric($cost) ||
        !is_numeric($selling) ||
        !ctype_digit((string)$reorder) ||
        $cost < 0 ||
        $selling < 0
    ) {

        $error = "Please enter valid product information.";

    } else {

        try {

            if ($id > 0) {

                $stmt = $conn->prepare(
                    "UPDATE products SET
                    sku = ?,
                    product_name = ?,
                    category_id = ?,
                    description = ?,
                    cost_price = ?,
                    selling_price = ?,
                    reorder_level = ?
                    WHERE id = ?"
                );

                $stmt->execute([
                    $sku,
                    $name,
                    $category ?: null,
                    $description,
                    $cost,
                    $selling,
                    $reorder,
                    $id
                ]);

            } else {

                $stmt = $conn->prepare(
                    "INSERT INTO products
                    (sku, product_name, category_id,
                    description, cost_price, selling_price,
                    quantity, reorder_level)
                    VALUES (?, ?, ?, ?, ?, ?, 0, ?)"
                );

                $stmt->execute([
                    $sku,
                    $name,
                    $category ?: null,
                    $description,
                    $cost,
                    $selling,
                    $reorder
                ]);
            }

            flash("success", "Product saved successfully.");

            redirect("products.php");

        } catch (PDOException $e) {

            $error = "Could not save product. Check that the SKU is unique.";
        }
    }

    $product = array_merge($product, $_POST);
}

$pageTitle = $id ? "Edit Product" : "Add Product";

require "includes/header.php";
?>

<div class="form-card">

    <h2><?= e($pageTitle) ?></h2>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>SKU / Product Code</label>
        <input name="sku" required
               value="<?= e($product["sku"]) ?>">

        <label>Product Name</label>
        <input name="product_name" required
               value="<?= e($product["product_name"]) ?>">

        <label>Category</label>

        <select name="category_id">

            <option value="">Uncategorized</option>

            <?php foreach ($categories as $c): ?>

                <option value="<?= $c["id"] ?>"
                    <?= (string)$product["category_id"] === (string)$c["id"] ? "selected" : "" ?>>

                    <?= e($c["category_name"]) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <label>Description</label>
        <textarea name="description"><?= e($product["description"]) ?></textarea>

        <label>Cost Price</label>
        <input type="number" name="cost_price"
               step="0.01" min="0" required
               value="<?= e($product["cost_price"]) ?>">

        <label>Selling Price</label>
        <input type="number" name="selling_price"
               step="0.01" min="0" required
               value="<?= e($product["selling_price"]) ?>">

        <label>Reorder Level</label>
        <input type="number" name="reorder_level"
               min="0" required
               value="<?= e($product["reorder_level"]) ?>">

        <br><br>

        <button class="btn">Save Product</button>

        <a href="products.php" class="btn secondary">
            Cancel
        </a>

    </form>

</div>

<?php require "includes/footer.php"; ?>