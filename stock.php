<?php

require_once "bootstrap.php";

require_login();

$pageTitle = "Stock Management";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $productId = (int)($_POST["product_id"] ?? 0);
    $type = $_POST["movement_type"] ?? "";
    $quantity = $_POST["quantity"] ?? "";
    $notes = trim($_POST["notes"] ?? "");

    if (
        !$productId ||
        !in_array($type, ["IN", "OUT"], true) ||
        !ctype_digit((string)$quantity) ||
        (int)$quantity < 1
    ) {

        $error = "Enter valid stock information.";

    } else {

        try {

            $conn->beginTransaction();

            $stmt = $conn->prepare(
                "SELECT quantity FROM products
                 WHERE id = ? FOR UPDATE"
            );

            $stmt->execute([$productId]);

            $product = $stmt->fetch();

            if (!$product) {
                throw new RuntimeException("Product not found.");
            }

            $oldQuantity = (int)$product["quantity"];
            $amount = (int)$quantity;

            $newQuantity = $type === "IN"
                ? $oldQuantity + $amount
                : $oldQuantity - $amount;

            if ($newQuantity < 0) {
                throw new RuntimeException("Not enough stock available.");
            }

            $stmt = $conn->prepare(
                "UPDATE products SET quantity = ?
                 WHERE id = ?"
            );

            $stmt->execute([
                $newQuantity,
                $productId
            ]);

            $stmt = $conn->prepare(
                "INSERT INTO stock_movements
                (product_id, user_id, movement_type,
                 quantity, previous_quantity, new_quantity, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->execute([
                $productId,
                $_SESSION["user_id"],
                $type,
                $amount,
                $oldQuantity,
                $newQuantity,
                $notes
            ]);

            $conn->commit();

            flash("success", "Stock updated successfully.");

            redirect("stock.php");

        } catch (Throwable $e) {

            if ($conn->inTransaction()) {
                $conn->rollBack();
            }

            $error = $e->getMessage();
        }
    }
}

$products = $conn->query(
    "SELECT id, sku, product_name, quantity
     FROM products ORDER BY product_name"
)->fetchAll();

require "includes/header.php";
?>

<div class="grid two-col">

    <section class="form-card">

        <h2>Record Stock Movement</h2>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>Select Product</label>

            <select name="product_id" required>

                <option value="">Choose Product</option>

                <?php foreach ($products as $p): ?>

                    <option value="<?= $p["id"] ?>">

                        <?= e($p["product_name"]) ?>
                        (Stock: <?= $p["quantity"] ?>)

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Movement Type</label>

            <select name="movement_type">

                <option value="IN">Stock In</option>
                <option value="OUT">Stock Out</option>

            </select>

            <label>Quantity</label>

            <input type="number"
                   name="quantity"
                   min="1"
                   required>

            <label>Notes</label>

            <textarea name="notes"></textarea>

            <br><br>

            <button class="btn">Update Stock</button>

        </form>

    </section>

    <section class="panel">

        <h2>Current Stock</h2>

        <br>

        <table>

            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($products as $p): ?>

                    <tr>
                        <td><?= e($p["product_name"]) ?></td>
                        <td><?= $p["quantity"] ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </section>

</div>

<?php require "includes/footer.php"; ?>