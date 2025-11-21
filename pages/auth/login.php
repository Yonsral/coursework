<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) $errors[] = 'Invalid CSRF';
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') $errors[] = 'Please enter email and password';
    if (empty($errors)) {
        $user = get_user_by_email($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            // login success
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: ../../index.php');
            exit;
        } else {
            $errors[] = 'Email or password is incorrect';
        }
    }
}
include '../../includes/header.php';
include 'login.html.php';
include '../../includes/footer.php';
