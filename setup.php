<?php

require_once "includes/bootstrap.php";

$count = (int)$conn->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

if ($count > 0) {
    redirect("login.php");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {
        $error = "Enter valid information and a password of at least 8 characters.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO users
            (name, email, password_hash, role)
            VALUES (?, ?, ?, 'admin')"
        );

        $stmt->execute([
            $name,
            $email,
            password_hash($password, PASSWORD_DEFAULT)
        ]);

        session_regenerate_id(true);

        $_SESSION["user_id"] = $conn->lastInsertId();
        $_SESSION["name"] = $name;
        $_SESSION["role"] = "admin";

        redirect("index.php");
    }
}

$pageTitle = "Create Administrator";

require "includes/auth_header.php";
?>

<div class="auth-card">

    <div class="auth-brand">StockWise</div>

    <h1>Create Administrator</h1>

    <p>Set up your inventory system account.</p>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Full Name</label>
        <input type="text" name="name" required>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password"
               name="password"
               minlength="8"
               required>

        <button class="btn">Create Account</button>

    </form>

    <div class="auth-foot">
        After creating the administrator account,
        delete setup.php from the project.
    </div>

</div>

</body>
</html>