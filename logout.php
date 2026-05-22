<?php
session_start();
session_destroy();
header("Location: /barangay_system/login.php");
exit();
?>