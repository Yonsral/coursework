<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';
require_login();

// get modules
$mods = get_all_modules();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) $errors[] = 'Invalid CSRF';
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $module_id = $_POST['module_id'] ?? '';
    if ($title === '' || $content === '' || $module_id === '') $errors[] = 'Please fill in all information';

    // handle upload
    $image_path = null;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg','image/png','image/gif'];
        if (!in_array($_FILES['image']['type'], $allowed)) {
            $errors[] = 'Only JPG/PNG/GIF are allowed';
        } else {
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $fn = '../../uploads/'.bin2hex(random_bytes(8)).'.'.$ext;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], __DIR__.'/'. $fn)) {
                $errors[] = 'Image upload failed';
            } else {
                $image_path = '/uploads/'.basename($fn);
            }
        }
    }

    if (empty($errors)) {
        create_post($title, $content, $image_path, $_SESSION['user_id'], $module_id);
        header('Location: ../../index.php');
        exit;
    }
}

include '../../includes/header.php';
include 'add_post.html.php';
include '../../includes/footer.php';
