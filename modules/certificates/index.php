<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$search     = isset($_GET['q'])    ? sanitize($_GET['q'])    : '';
$type_filter = isset($_GET['type']) ? sanitize($_GET['type']) : '';

$where = "WHERE 1=1";
if ($search)      $where .= " AND (c.certificate_no LIKE '%$search%' OR r.last_name LIKE '%$search%' OR r.first_name LIKE '%$search%')";
if ($type_filter) $where .= " AND c.certificate_type='$type_filter'";

$certs = $conn->query("
    SELECT c.*, CONCAT(r.last_name, ', ', r.first_name) as resident_name, u.full_name as issued_by_name
    FROM certificates c
    JOIN residents r ON c.resident_id = r.id
    LEFT JOIN users u ON c.issued_by = u.id
    $where
    ORDER BY c.created_at DESC
");

$total    = $conn->query("SELECT COUNT(*) as c FROM certificates")->fetch_assoc()['c'];
$month    = $conn->query("SELECT COUNT(*) as c FROM certificates WHERE MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")->fetch_assoc()['c'];
$clearance = $conn->query("SELECT COUNT(*) as c FROM certificates WHERE certificate_type='Barangay Clearance'")->fetch_assoc()['c'];
$indigency = $conn->query("SELECT COUNT(*) as c FROM certificates WHERE certificate_type='Certificate of Indigency'")->fetch_assoc()['c'];
?>
<!DOCTYPE html><html><head>
<title>Certificates - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">📄 Certificate Records</div>

        <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
            <div class="stat-card"><h2><?= $total ?></h2><p>Total Issued</p></div>
            <div class="stat-card" style="border-top-color:#1a7a3c"><h2><?= $month ?></h2><p>This Month</p></div>
            <div class="stat-card" style="border-top-color:#d4880a"><h2><?= $clearance ?></h2><p>Barangay Clearance</p></div>
            <div class="stat-card" style="border-top-color:#6c757d"><h2><?= $indigency ?></h2><p>Indigency Cert.</p></div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
                    <input type="text" name="q" class="form-control" placeholder="Search by name or cert no..." value="<?= $search ?>" style="width:220px;">
                    <select name="type" class="form-control" style="width:210px;">
                        <option value="">All Types</option>
                        <?php foreach(['Barangay Clearance','Certificate of Residency','Certificate of Indigency','Business Clearance'] as $t): ?>
                        <option <?= $type_filter==$t?'selected':'' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-primary btn-sm">Filter</button>
                    <a href="index.php" class="btn btn-secondary btn-sm">Clear</a>
                </form>
                <a href="add.php" class="btn btn-success btn-sm">+ Issue Certificate</a>
            </div>
            <table>
                <tr><th>Cert No.</th><th>Resident</th><th>Type</th><th>Purpose</th><th>Issued By</th><th>Date</th><th>Status</th><th>Action</th></tr>
                <?php while($c = $certs->fetch_assoc()): ?>
                <tr>
                    <td><?= $c['certificate_no'] ?></td>
                    <td><?= $c['resident_name'] ?></td>
                    <td><?= $c['certificate_type'] ?></td>
                    <td><?= $c['purpose'] ?></td>
                    <td><?= $c['issued_by_name'] ?></td>
                    <td><?= $c['issued_date'] ?></td>
                    <td><span class="badge badge-<?= $c['status']=='Issued'?'success':'warning' ?>"><?= $c['status'] ?></span></td>
                    <td><a href="print.php?id=<?= $c['id'] ?>" class="btn btn-secondary btn-sm">🖨️ Print</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div></div>
</body></html>