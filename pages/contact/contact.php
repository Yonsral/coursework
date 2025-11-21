<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';
$errors = [];
$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) $errors[] = 'Invalid CSRF';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name=='' || $email=='' || $message=='') $errors[] = 'Please fill in all information';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email is not valid';
    if (empty($errors)) {
        create_contact_message($name, $email, $message);
        // Optional: send mail to admin here with mail() or PHPMailer
        $success = true;
    }
}

include '../../includes/header.php';
include 'contact.html.php';
include '../../includes/footer.php';
