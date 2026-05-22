<?php
require_once 'config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$residents = $conn->query("SELECT COUNT(*) as c FROM residents WHERE status='Active'")->fetch_assoc()['c'];
$certs = $conn->query("SELECT COUNT(*) as c FROM certificates WHERE MONTH(created_at)=MONTH(NOW())")->fetch_assoc()['c'];
$blotter = $conn->query("SELECT COUNT(*) as c FROM blotter WHERE status='Filed'")->fetch_assoc()['c'];
$users = $conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc()['c'];

$recent = $conn->query("SELECT r.*, res.first_name, res.last_name FROM certificates r JOIN residents res ON r.resident_id=res.id ORDER BY r.created_at DESC LIMIT 8");
?>
<!DOCTYPE html><html><head>
<title>Dashboard - Barangay DBMS</title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<div class="wrapper">
<?php include 'includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">
            👤 <?= $_SESSION['full_name'] ?> (<?= strtoupper($_SESSION['role']) ?>)
            <a href="logout.php">Logout</a>
        </div>
    </div>
    <div class="content">
        <div class="page-title">📊 Dashboard Overview</div>
        <div class="stats-grid">
            <div class="stat-card"><h2><?= $residents ?></h2><p>Active Residents</p></div>
            <div class="stat-card"><h2><?= $certs ?></h2><p>Certificates This Month</p></div>
            <div class="stat-card"><h2><?= $blotter ?></h2><p>Open Blotter Cases</p></div>
            <div class="stat-card"><h2><?= $users ?></h2><p>System Users</p></div>
        </div>
        <div class="table-card">
            <div class="table-header">
                <strong>Recent Certificate Requests</strong>
                <a href="modules/certificates/add.php" class="btn btn-primary btn-sm">+ New Certificate</a>
            </div>
            <table>
                <tr><th>Cert. No.</th><th>Resident</th><th>Type</th><th>Date</th><th>Status</th><th>Action</th></tr>
                <?php while($row = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['certificate_no'] ?></td>
                    <td><?= $row['last_name'] ?>, <?= $row['first_name'] ?></td>
                    <td><?= $row['certificate_type'] ?></td>
                    <td><?= $row['issued_date'] ?></td>
                    <td><span class="badge badge-<?= $row['status']=='Issued'?'success':($row['status']=='Pending'?'warning':'info') ?>"><?= $row['status'] ?></span></td>
                    <td><a href="modules/certificates/print.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">Print</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div></div>
</body></html>