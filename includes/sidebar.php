<?php if (!isLoggedIn()) redirect('login.php'); ?>
<div class="sidebar">
    <div class="sidebar-header">
        <img src="<?= BASE_URL ?>assets/img/logo.png" alt="Logo">
        <h3>BARANGAY STO. ROSARIO<br>SILANGAN, PATEROS</h3>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Main</div>
        <a href="<?= BASE_URL ?>dashboard.php" <?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'class="active"':'' ?>>🏠 Dashboard</a>
        
        <div class="nav-section">Records</div>
        <a href="<?= BASE_URL ?>modules/residents/index.php">👥 Residents</a>
        <a href="<?= BASE_URL ?>modules/households/index.php">🏘️ Households</a>
        
        <div class="nav-section">Services</div>
        <a href="<?= BASE_URL ?>modules/certificates/index.php">📄 Certificates</a>
        <a href="<?= BASE_URL ?>modules/blotter/index.php">📋 Blotter</a>
        
        <?php if ($_SESSION['role'] === 'admin'): ?>
        <div class="nav-section">Admin</div>
        <a href="<?= BASE_URL ?>modules/users/index.php">👤 User Accounts</a>
        <a href="<?= BASE_URL ?>modules/reports/index.php">📊 Reports</a>
        <?php endif; ?>
        
        <div class="nav-section">Account</div>
        <a href="<?= BASE_URL ?>logout.php">🚪 Logout</a>
    </nav>
</div>