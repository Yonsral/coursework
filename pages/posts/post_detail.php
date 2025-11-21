<?php
require_once '../../includes/db_connect.php';
require_once '../../includes/functions.php';
$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: ../../index.php');
    exit;
}
// fetch post
$post = get_post_detail($id);
if (!$post) { echo "Post not found"; exit; }

// handle comment submission
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment_text'])) {
    if (!is_logged_in()) { $errors[] = 'You must login to comment'; }
    if (!check_csrf($_POST['csrf'] ?? '')) $errors[] = 'Invalid CSRF';
    $comment_text = trim($_POST['comment_text']);
    if ($comment_text === '') $errors[] = 'Comment cannot be empty';
    if (empty($errors)) {
        create_comment($id, $_SESSION['user_id'], $comment_text);
        header("Location: post_detail.php?id=$id");
        exit;
    }
}

// get comments
$comments = get_post_comments($id);

include '../../includes/header.php';
include 'post_detail.html.php';
include '../../includes/footer.php';
