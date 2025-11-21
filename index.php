<?php
require_once 'includes/db_connect.php';
require_once 'includes/functions.php';

// search / filter
$q = trim($_GET['q'] ?? '');
$module_filter = $_GET['module'] ?? '';

// get modules for filter dropdown
$mods = get_all_modules();

// fetch posts with user and module
$posts = search_posts($q, $module_filter);

include 'includes/header.php';
include 'index.html.php';
include 'includes/footer.php';
