<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

$posts = get_all_posts();

include '../includes/header.php';
include 'manage_posts.html.php';
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    delete_post($id);
    header('Location: manage_posts.php');
    exit;
}
include '../includes/footer.php';
