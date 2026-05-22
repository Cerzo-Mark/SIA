<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$search  = isset($_GET['q'])     ? sanitize($_GET['q'])     : '';
$purok   = isset($_GET['purok']) ? sanitize($_GET['purok']) : '';

$where = "WHERE 1=1";
if ($search) $where .= " AND (h.household_no LIKE '%$search%' OR h.street LIKE '%$search%' OR CONCAT(r.last_name,' ',r.first_name) LIKE '%$search%')";
if ($purok)  $where .= " AND h.purok='$purok'";

$households = $conn->query("
    SELECT h.*, CONCAT(r.last_name, ', ', r.first_name) as head_name
    FROM households h
    LEFT JOIN residents r ON h.head_resident_id = r.id
    $where
    ORDER BY h.created_at DESC
");

$total    = $conn->query("SELECT COUNT(*) as c FROM households")->fetch_assoc()['c'];
$active   = $conn->query("SELECT COUNT(*) as c FROM households WHERE status='Active'")->fetch_assoc()['c'];
$members  = $conn->query("SELECT COUNT(*) as c FROM household_members")->fetch_assoc()['c'];
$puroks   = $conn->query("SELECT DISTINCT purok FROM households WHERE purok != '' ORDER BY purok");
?>
<!DOCTYPE html><html><head>
<title>Households - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">🏘️ Household Records</div>

        <div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
            <div class="stat-card"><h2><?= $total ?></h2><p>Total Households</p></div>
            <div class="stat-card" style="border-top-color:#1a7a3c"><h2><?= $active ?></h2><p>Active Households</p></div>
            <div class="stat-card" style="border-top-color:#d4880a"><h2><?= $members ?></h2><p>Total Members Logged</p></div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap;">
                    <input type="text" name="q" class="form-control" placeholder="Search household no, street, head..." value="<?= $search ?>" style="width:250px;">
                    <select name="purok" class="form-control" style="width:160px;">
                        <option value="">All Puroks</option>
                        <?php while($p = $puroks->fetch_assoc()): ?>
                        <option <?= $purok==$p['purok']?'selected':'' ?>><?= $p['purok'] ?></option>
                        <?php endwhile; ?>
                    </select>
                    <button class="btn btn-primary btn-sm">Filter</button>
                    <a href="index.php" class="btn btn-secondary btn-sm">Clear</a>
                </form>
                <a href="add.php" class="btn btn-success btn-sm">+ Add Household</a>
            </div>

            <table>
                <tr>
                    <th>Household No.</th>
                    <th>Address</th>
                    <th>Purok</th>
                    <th>Household Head</th>
                    <th>Members</th>
                    <th>Housing Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
                <?php while($h = $households->fetch_assoc()): ?>
                <tr>
                    <td><?= $h['household_no'] ?></td>
                    <td><?= $h['house_number'] ?> <?= $h['street'] ?></td>
                    <td><?= $h['purok'] ?: 'N/A' ?></td>
                    <td><?= $h['head_name'] ?: '<em style="color:#888;">Not set</em>' ?></td>
                    <td style="text-align:center;"><?= $h['total_members'] ?></td>
                    <td><?= $h['housing_type'] ?></td>
                    <td><span class="badge badge-<?= $h['status']=='Active'?'success':'danger' ?>"><?= $h['status'] ?></span></td>
                    <td style="white-space:nowrap;">
                        <a href="view.php?id=<?= $h['id'] ?>" class="btn btn-secondary btn-sm">View</a>
                        <a href="edit.php?id=<?= $h['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div></div>
</body></html>