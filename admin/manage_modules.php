<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['module_name'])) {
    if (!check_csrf($_POST['csrf'] ?? '')) $errors[] = 'Invalid CSRF';
    $name = trim($_POST['module_name']);
    if ($name === '') $errors[] = 'Module name required';
    if (empty($errors)) {
        create_module($name);
        header('Location: manage_modules.php');
        exit;
    }
}
if (isset($_GET['delete'])) {
    delete_module($_GET['delete']);
    header('Location: manage_modules.php');
    exit;
}

$modules = get_all_modules();
include '../includes/header.php';
include 'manage_modules.html.php';
if (isset($_GET['delete'])) {
    delete_module($_GET['delete']);
    header('Location: manage_modules.php');
    exit;
}
include '../includes/footer.php';
