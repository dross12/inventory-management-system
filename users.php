<?php

require_once "bootstrap.php";

require_admin();

$pageTitle = "User Management";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    verify_csrf();

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "staff";

    if (
        $name === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8 ||
        !in_array($role, ["admin", "staff"], true)
    ) {

        $error = "Enter valid user information.";

    } else {

        try {

            $stmt = $conn->prepare(
                "INSERT INTO users
                (name, email, password_hash, role)
                VALUES (?, ?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $role
            ]);

            flash("success", "User account created.");

            redirect("users.php");

        } catch (PDOException $e) {

            $error = "Email address already exists.";
        }
    }
}

$users = $conn->query(
    "SELECT id, name, email, role, created_at
     FROM users ORDER BY created_at DESC"
)->fetchAll();

require "includes/header.php";
?>

<div class="grid two-col">

    <section class="form-card">

        <h2>Create User Account</h2>

        <?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrf_token()) ?>">

            <label>Name</label>
            <input name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password"
                   name="password"
                   minlength="8"
                   required>

            <label>Role</label>

            <select name="role">
                <option value="staff">Staff</option>
                <option value="admin">Administrator</option>
            </select>

            <br><br>

            <button class="btn">Create User</button>

        </form>

    </section>

    <section class="panel">

        <h2>Registered Users</h2>

        <br>

        <table>

            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($users as $u): ?>

                    <tr>
                        <td><?= e($u["name"]) ?></td>
                        <td><?= e($u["email"]) ?></td>
                        <td><?= e(ucfirst($u["role"])) ?></td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </section>

</div>

<?php require "includes/footer.php"; ?>