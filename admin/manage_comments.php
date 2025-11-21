<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if (isset($_GET['delete'])) {
    delete_comment($_GET['delete']);
    header('Location: manage_comments.php');
    exit;
}

$comments = get_all_comments();
include '../includes/header.php';
include 'manage_comments.html.php';
if (isset($_GET['delete'])) {
    delete_comment($_GET['delete']);
    header('Location: manage_comments.php');
    exit;
}
include '../includes/footer.php';
