<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

// get stats
$total_users = count_users();
$total_posts = count_posts();
$total_modules = count_modules();
$total_contacts = count_contact_messages();

include '../includes/header.php';
include 'dashboard.html.php';
include '../includes/footer.php';
