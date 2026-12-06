<?php

session_start();

require_once __DIR__ . '/database.php';



function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function redirect($page) {
    header("Location: $page");
    exit;
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf() {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals(csrf_token(), $token)) {
        die("Invalid form submission. Refresh and try again.");
    }
}

function require_login() {
    if (empty($_SESSION['user_id'])) {
        redirect("login.php");
    }
}

function require_admin() {
    require_login();

    if ($_SESSION['role'] !== 'admin') {
        die("Access denied.");
    }
}

function flash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash() {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $message;
}

function money($amount) {
    return '$' . number_format((float)$amount, 2);
}