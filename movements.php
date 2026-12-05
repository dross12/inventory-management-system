<?php

require_once "bootstrap.php";

require_login();

$pageTitle = "Stock History";

$movements = $conn->query(
    "SELECT sm.*, p.product_name, p.sku, u.name AS user_name
     FROM stock_movements sm
     JOIN products p ON p.id = sm.product_id
     LEFT JOIN users u ON u.id = sm.user_id
     ORDER BY sm.movement_date DESC"
)->fetchAll();

require "includes/header.php";
?>

<section class="panel">

    <h2>Stock Movement Records</h2>

    <br>

    <div class="table-wrap">

        <table id="movement-table">

            <thead>
                <tr>
                    <th>Date</th>
                    <th>Product</th>
                    <th>Movement</th>
                    <th>Quantity</th>
                    <th>Previous Stock</th>
                    <th>New Stock</th>
                    <th>Recorded By</th>
                    <th>Notes</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($movements as $m): ?>

                    <tr>

                        <td><?= e($m["movement_date"]) ?></td>

                        <td><?= e($m["product_name"]) ?></td>

                        <td><?= e($m["movement_type"]) ?></td>

                        <td><?= $m["quantity"] ?></td>

                        <td><?= $m["previous_quantity"] ?></td>

                        <td><?= $m["new_quantity"] ?></td>

                        <td><?= e($m["user_name"] ?? "Unknown") ?></td>

                        <td><?= e($m["notes"]) ?></td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</section>

<?php require "includes/footer.php"; ?>