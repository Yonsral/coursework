<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid CSRF token';
    }
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($username === '' || $email === '' || $password === '') $errors[] = 'Please fill in all required fields';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid';
    if ($password !== $confirm) $errors[] = 'Password confirmation does not match';
    if (empty($errors)) {
        // check email exists
        if (get_user_by_email($email)) {
            $errors[] = 'Email already exists';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            register_user($username, $email, $hash);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}
include '../../includes/header.php';
include 'register.html.php';
include '../../includes/footer.php';
