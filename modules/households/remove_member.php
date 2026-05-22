<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$hh_id     = (int)$_GET['hh_id'];
$member_id = (int)$_GET['member_id'];

$conn->query("DELETE FROM household_members WHERE id=$member_id AND household_id=$hh_id");

// Update member count
$count = $conn->query("SELECT COUNT(*) as c FROM household_members WHERE household_id=$hh_id")->fetch_assoc()['c'];
$conn->query("UPDATE households SET total_members=$count WHERE id=$hh_id");

header("Location: view.php?id=$hh_id");
exit();
?>