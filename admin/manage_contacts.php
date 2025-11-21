<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
require_admin();

if (isset($_GET['delete'])) {
    delete_contact_message($_GET['delete']);
    header('Location: manage_contacts.php');
    exit;
}

$msgs = get_all_contact_messages();
include '../includes/header.php';
include 'manage_contacts.html.php';
if (isset($_GET['delete'])) {
    delete_contact_message($_GET['delete']);
    header('Location: manage_contacts.php');
    exit;
}
include '../includes/footer.php';
