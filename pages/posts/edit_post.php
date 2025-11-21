<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ../../index.php'); exit; }
$post = get_post_by_id($id);
if (!$post) { echo "Not found"; exit; }

// only owner or admin can edit
if ($_SESSION['user_id'] != $post['user_id'] && !is_admin()) {
    echo "Access denied"; exit;
}

$mods = get_all_modules();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf'] ?? '')) $errors[] = 'Invalid CSRF';
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $module_id = $_POST['module_id'] ?? '';
    if ($title === '' || $content === '' || $module_id === '') $errors[] = 'Please fill in all information';

    // upload if new file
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
                // optionally unlink old image
                if ($post['image_path'] && file_exists(__DIR__ . $post['image_path'])) {
                    @unlink(__DIR__ . $post['image_path']);
                }
            }
        }
    } else {
        $image_path = $post['image_path'];
    }

    if (empty($errors)) {
        update_post($id, $title, $content, $image_path, $module_id);
        header("Location: post_detail.php?id=$id");
        exit;
    }
}

include '../../includes/header.php';
include 'edit_post.html.php';
include '../../includes/footer.php';
