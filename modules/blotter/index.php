<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$search        = isset($_GET['q'])      ? sanitize($_GET['q'])      : '';
$status_filter = isset($_GET['status']) ? sanitize($_GET['status']) : '';

$where = "WHERE 1=1";
if ($search)        $where .= " AND (bl.blotter_no LIKE '%$search%' OR r.last_name LIKE '%$search%' OR bl.respondent_name LIKE '%$search%' OR bl.incident_type LIKE '%$search%')";
if ($status_filter) $where .= " AND bl.status='$status_filter'";

$blotters = $conn->query("
    SELECT bl.*, CONCAT(r.last_name, ', ', r.first_name) as complainant_name, u.full_name as handled_by_name
    FROM blotter bl
    LEFT JOIN residents r ON bl.complainant_id = r.id
    LEFT JOIN users u ON bl.handled_by = u.id
    $where
    ORDER BY bl.created_at DESC
");

$filed      = $conn->query("SELECT COUNT(*) as c FROM blotter WHERE status='Filed'")->fetch_assoc()['c'];
$ongoing    = $conn->query("SELECT COUNT(*) as c FROM blotter WHERE status='Under Investigation'")->fetch_assoc()['c'];
$resolved   = $conn->query("SELECT COUNT(*) as c FROM blotter WHERE status='Resolved'")->fetch_assoc()['c'];
$total_blot = $conn->query("SELECT COUNT(*) as c FROM blotter")->fetch_assoc()['c'];
?>
<!DOCTYPE html><html><head>
<title>Blotter - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">📋 Blotter Records</div>

        <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
            <div class="stat-card"><h2><?= $total_blot ?></h2><p>Total Cases</p></div>
            <div class="stat-card" style="border-top-color:#d4880a"><h2><?= $filed ?></h2><p>Filed</p></div>
            <div class="stat-card" style="border-top-color:#003087"><h2><?= $ongoing ?></h2><p>Under Investigation</p></div>
            <div class="stat-card" style="border-top-color:#1a7a3c"><h2><?= $resolved ?></h2><p>Resolved</p></div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
                    <input type="text" name="q" class="form-control" placeholder="Search name, incident, blotter no..." value="<?= $search ?>" style="width:250px;">
                    <select name="status" class="form-control" style="width:180px;">
                        <option value="">All Status</option>
                        <?php foreach(['Filed','Under Investigation','Resolved','Dismissed'] as $s): ?>
                        <option <?= $status_filter==$s?'selected':'' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary btn-sm">Filter</button>
                    <a href="index.php" class="btn btn-secondary btn-sm">Clear</a>
                </form>
                <a href="add.php" class="btn btn-success btn-sm">+ File Blotter</a>
            </div>
            <table>
                <tr><th>Blotter No.</th><th>Complainant</th><th>Respondent</th><th>Incident Type</th><th>Date</th><th>Handled By</th><th>Status</th><th>Action</th></tr>
                <?php while($bl = $blotters->fetch_assoc()): ?>
                <?php
                    $badge = match($bl['status']) {
                        'Filed'              => 'warning',
                        'Under Investigation'=> 'info',
                        'Resolved'           => 'success',
                        'Dismissed'          => 'danger',
                        default              => 'info'
                    };
                ?>
                <tr>
                    <td><?= $bl['blotter_no'] ?></td>
                    <td><?= $bl['complainant_name'] ?></td>
                    <td><?= $bl['respondent_name'] ?></td>
                    <td><?= $bl['incident_type'] ?></td>
                    <td><?= $bl['incident_date'] ?></td>
                    <td><?= $bl['handled_by_name'] ?></td>
                    <td><span class="badge badge-<?= $badge ?>"><?= $bl['status'] ?></span></td>
                    <td><a href="edit.php?id=<?= $bl['id'] ?>" class="btn btn-warning btn-sm">Update</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div></div>
</body></html>