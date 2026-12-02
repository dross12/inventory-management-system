<?php
require_once "config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: products.php");
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Invalid product ID.");
}

try {
    $stmt = $conn->prepare(
        "DELETE FROM products WHERE id = ?"
    );

    $stmt->execute([$id]);

    header("Location: products.php");
    exit;

} catch (PDOException $e) {
    die("This product cannot be deleted because it has stock movement records.");
}