<?php require 'config.php';
if(!isset($_SESSION['role'])) header('Location: index.php');

switch($_SESSION['role']){
    case 'admin': header('Location: admin/manage_users.php'); exit;
    case 'owner': header('Location: owner/view_properties.php'); exit;
    default:      header('Location: user/search.php'); exit;
}


