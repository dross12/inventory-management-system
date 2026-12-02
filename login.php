<?php

require_once "bootstrap.php";

if (!empty($_SESSION["user_id"])) {
    redirect("index.php");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    if (
        $user &&
        password_verify($password, $user["password_hash"])
    ) {

        session_regenerate_id(true);

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        redirect("index.php");

    } else {
        $error = "Incorrect email or password.";
    }
}

$pageTitle = "Login";

require "includes/auth_header.php";
?>

<div class="auth-card">

    <div class="auth-brand">StockWise</div>

    <h1>Welcome Back</h1>

    <p>Sign in to manage your inventory.</p>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button class="btn">Login</button>

    </form>

    <div class="auth-foot">
        First time using the system?
        Visit <a href="setup.php">setup.php</a>.
    </div>

</div>

</body>
</html>