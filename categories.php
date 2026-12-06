<?php

require_once "bootstrap.php";

require_login();

$pageTitle = "Categories";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    if (($_POST["action"] ?? "") === "delete") {

        require_admin();

        $id = (int)$_POST["id"];

        $stmt = $conn->prepare(
            "DELETE FROM categories WHERE id = ?"
        );

        $stmt->execute([$id]);

        flash("success", "Category deleted.");

        redirect("categories.php");
    }

    $name = trim($_POST["category_name"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($name === "") {

        $error = "Enter a category name.";

    } else {

        try {

            $stmt = $conn->prepare(
                "INSERT INTO categories
                (category_name, description)
                VALUES (?, ?)"
            );

            $stmt->execute([$name, $description]);

            flash("success", "Category added.");

            redirect("categories.php");

        } catch (PDOException $e) {

            $error = "Category already exists.";
        }
    }
}

$categories = $conn->query(
    "SELECT c.*, COUNT(p.id) AS product_count
     FROM categories c
     LEFT JOIN products p ON p.category_id = c.id
     GROUP BY c.id
     ORDER BY c.category_name"
)->fetchAll();

require "includes/header.php";
?>

<div class="grid two-col">

    <section class="form-card">

        <h2>Add Category</h2>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>Category Name</label>
            <input type="text"
                   name="category_name"
                   required>

            <label>Description</label>
            <textarea name="description"></textarea>

            <br><br>

            <button class="btn">Add Category</button>

        </form>

    </section>

    <section class="panel">

        <h2>Existing Categories</h2>

        <br>

        <table>

            <thead>
                <tr>
                    <th>Category</th>
                    <th>Products</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($categories as $c): ?>

                    <tr>

                        <td><?= e($c["category_name"]) ?></td>

                        <td><?= $c["product_count"] ?></td>

                        <td>

                            <?php if ($_SESSION["role"] === "admin"): ?>

                                <form method="POST"
                                      data-confirm="Delete this category?">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e(csrf_token()) ?>">

                                    <input type="hidden"
                                           name="action"
                                           value="delete">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= $c["id"] ?>">

                                    <button class="btn small danger">
                                        Delete
                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </section>

</div>

<?php require "includes/footer.php"; ?>