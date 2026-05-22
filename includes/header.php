<?php
if (!defined('BASE_URL')) define('BASE_URL', '/barangay_system/');
require_once $_SERVER['DOCUMENT_ROOT'] . '/barangay_system/config/db.php';
if (!isLoggedIn()) redirect(BASE_URL . 'login.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>Barangay DBMS</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="wrapper">
<?php include $_SERVER['DOCUMENT_ROOT'] . '/barangay_system/includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">
            👤 <?= $_SESSION['full_name'] ?> (<?= strtoupper($_SESSION['role']) ?>)
            <a href="<?= BASE_URL ?>logout.php">Logout</a>
        </div>
    </div>
    <div class="content">