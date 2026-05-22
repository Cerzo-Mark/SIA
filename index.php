<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: /barangay_system/dashboard.php");
} else {
    header("Location: /barangay_system/login.php");
}
exit();
?>