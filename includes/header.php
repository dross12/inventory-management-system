<?php
$pageTitle = $pageTitle ?? "Inventory Management";
$currentPage = basename($_SERVER['PHP_SELF']);
$notice = get_flash();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | StockWise</title>

    <link rel="stylesheet" href="style.css">
    <script src="app.js" defer></script>
</head>

<body>

<div class="app-shell">

    <aside class="sidebar">

        <a href="index.php" class="brand">
            <span class="brand-mark">S</span>
            <span>
                StockWise
                <small>Inventory System</small>
            </span>
        </a>

        <nav>
            <a href="index.php"
               class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">
                ▦ Dashboard
            </a>

            <a href="products.php"
               class="<?= $currentPage === 'products.php' || $currentPage === 'product_form.php' ? 'active' : '' ?>">
                ▤ Products
            </a>

            <a href="categories.php">▧ Categories</a>

            <a href="stock.php">⇅ Stock Management</a>

            <a href="movements.php">◷ Stock History</a>

            <a href="reports.php">▥ Reports</a>

            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                <a href="users.php">♙ Users</a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-bottom">

            <div class="user-mini">
                <span class="avatar">
                    <?= e(strtoupper(substr($_SESSION['name'] ?? 'U', 0, 1))) ?>
                </span>

                <span>
                    <?= e($_SESSION['name'] ?? 'User') ?>
                    <small><?= e(ucfirst($_SESSION['role'] ?? '')) ?></small>
                </span>
            </div>

            <a href="logout.php">↪ Sign out</a>

        </div>

    </aside>

    <main class="main">

        <header class="topbar">
            <div>
                <span class="eyebrow">INVENTORY WORKSPACE</span>
                <h1><?= e($pageTitle) ?></h1>
            </div>

            <div class="topbar-user">
                <?= e($_SESSION['name'] ?? '') ?>
            </div>
        </header>

        <?php if ($notice): ?>
            <div class="alert <?= e($notice['type']) ?>">
                <?= e($notice['message']) ?>
            </div>
        <?php endif; ?>