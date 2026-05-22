<?php
$page_title = 'View Resident';
define('BASE_URL', '/barangay_system/');
include BASE_URL . 'includes/header.php' ; // won't work with relative — use this instead:
?>
<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$id = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM residents WHERE id=$id")->fetch_assoc();
if (!$res) die("Resident not found.");

// Get certificates issued to this resident
$certs = $conn->query("SELECT * FROM certificates WHERE resident_id=$id ORDER BY created_at DESC");

// Get blotter cases involving this resident
$blotters = $conn->query("SELECT * FROM blotter WHERE complainant_id=$id ORDER BY created_at DESC");
?>
<!DOCTYPE html><html><head>
<title>View Resident - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">👤 Resident Profile</div>

        <div style="display:flex;gap:15px;margin-bottom:15px;">
            <a href="index.php" class="btn btn-secondary btn-sm">← Back to List</a>
            <a href="edit.php?id=<?= $res['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
            <a href="../certificates/add.php?resident_id=<?= $res['id'] ?>" class="btn btn-primary btn-sm">📄 Issue Certificate</a>
        </div>

        <!-- Profile Card -->
        <div class="form-card" style="margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                <h3 style="color:#003087;"><?= $res['last_name'] ?>, <?= $res['first_name'] ?> <?= $res['middle_name'] ?></h3>
                <span class="badge badge-<?= $res['status']=='Active'?'success':'danger' ?>" style="font-size:13px;padding:6px 12px;"><?= $res['status'] ?></span>
            </div>
            <table style="width:100%;font-size:13px;border-collapse:collapse;">
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;width:20%;border:1px solid #ddd;">Resident ID</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;width:30%;"><?= $res['resident_id'] ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;width:20%;border:1px solid #ddd;">Date of Birth</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['birthdate'] ? date('F j, Y', strtotime($res['birthdate'])) : 'N/A' ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Gender</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['gender'] ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Civil Status</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['civil_status'] ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Address</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;" colspan="3"><?= $res['address'] ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Contact No.</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['contact_number'] ?: 'N/A' ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Email</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['email'] ?: 'N/A' ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Occupation</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['occupation'] ?: 'N/A' ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Registered Voter</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $res['is_voter'] ? '✅ Yes' : '❌ No' ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Date Added</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;" colspan="3"><?= date('F j, Y h:i A', strtotime($res['created_at'])) ?></td>
                </tr>
            </table>
        </div>

        <!-- Certificates -->
        <div class="table-card" style="margin-bottom:20px;">
            <div class="table-header"><strong>📄 Certificates Issued</strong></div>
            <table>
                <tr><th>Cert No.</th><th>Type</th><th>Purpose</th><th>Date Issued</th><th>Status</th><th>Action</th></tr>
                <?php if ($certs->num_rows === 0): ?>
                <tr><td colspan="6" style="text-align:center;color:#888;padding:15px;">No certificates issued yet.</td></tr>
                <?php else: while($c = $certs->fetch_assoc()): ?>
                <tr>
                    <td><?= $c['certificate_no'] ?></td>
                    <td><?= $c['certificate_type'] ?></td>
                    <td><?= $c['purpose'] ?></td>
                    <td><?= $c['issued_date'] ?></td>
                    <td><span class="badge badge-<?= $c['status']=='Issued'?'success':'warning' ?>"><?= $c['status'] ?></span></td>
                    <td><a href="../certificates/print.php?id=<?= $c['id'] ?>" class="btn btn-secondary btn-sm">Print</a></td>
                </tr>
                <?php endwhile; endif; ?>
            </table>
        </div>

        <!-- Blotter -->
        <div class="table-card">
            <div class="table-header"><strong>📋 Blotter Cases</strong></div>
            <table>
                <tr><th>Blotter No.</th><th>Incident Type</th><th>Date</th><th>Status</th></tr>
                <?php if ($blotters->num_rows === 0): ?>
                <tr><td colspan="4" style="text-align:center;color:#888;padding:15px;">No blotter cases on record.</td></tr>
                <?php else: while($bl = $blotters->fetch_assoc()): ?>
                <tr>
                    <td><?= $bl['blotter_no'] ?></td>
                    <td><?= $bl['incident_type'] ?></td>
                    <td><?= $bl['incident_date'] ?></td>
                    <td><span class="badge badge-<?= $bl['status']=='Resolved'?'success':($bl['status']=='Filed'?'warning':'info') ?>"><?= $bl['status'] ?></span></td>
                </tr>
                <?php endwhile; endif; ?>
            </table>
        </div>

    </div>
</div></div>
</body></html>