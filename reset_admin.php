<?php
require_once "bootstrap.php";

$email = 'Dashawn1@gmail.com';
$newPassword = 'Dashawn1';

$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    "UPDATE users SET password_hash = ? WHERE email = ?"
);

$stmt->execute([$hashedPassword, $email]);

if ($stmt->rowCount() > 0) {
    echo "Administrator password successfully reset!";
} else {
    echo "No account updated. Check the email address.";
}
?>