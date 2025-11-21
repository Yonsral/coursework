<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';
require_login();

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: ../../index.php'); exit; }
$post = get_post_by_id($id);
if (!$post) { header('Location: ../../index.php'); exit; }

if ($_SESSION['user_id'] != $post['user_id'] && !is_admin()) {
    echo "Access denied"; exit;
}

delete_post($id);
header('Location: ../../index.php');
exit;
