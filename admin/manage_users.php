<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

// delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    delete_user($id);
    header('Location: manage_users.php');
    exit;
}

$users = get_all_users();
include '../includes/header.php';
include 'manage_users.html.php';
include '../includes/footer.php';
