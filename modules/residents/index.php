<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$search = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$where = $search ? "WHERE last_name LIKE '%$search%' OR first_name LIKE '%$search%' OR resident_id LIKE '%$search%'" : '';
$residents = $conn->query("SELECT * FROM residents $where ORDER BY last_name ASC");
?>
<!DOCTYPE html><html><head>
<title>Residents - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">👥 Resident Records</div>
        <div class="table-card">
            <div class="table-header">
                <form method="GET" style="display:flex;gap:10px;">
                    <input type="text" name="q" class="form-control" placeholder="Search by name or ID..." value="<?= $search ?>" style="width:250px;">
                    <button class="btn btn-primary btn-sm">Search</button>
                </form>
                <a href="add.php" class="btn btn-success btn-sm">+ Add Resident</a>
            </div>
            <table>
                <tr><th>Resident ID</th><th>Name</th><th>Gender</th><th>Civil Status</th><th>Address</th><th>Status</th><th>Actions</th></tr>
                <?php while($r = $residents->fetch_assoc()): ?>
                <tr>
                    <td><?= $r['resident_id'] ?></td>
                    <td><?= $r['last_name'] ?>, <?= $r['first_name'] ?> <?= $r['middle_name'] ?></td>
                    <td><?= $r['gender'] ?></td>
                    <td><?= $r['civil_status'] ?></td>
                    <td><?= $r['address'] ?></td>
                    <td><span class="badge badge-<?= $r['status']=='Active'?'success':'danger' ?>"><?= $r['status'] ?></span></td>
                    <td>
                        <a href="view.php?id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm">View</a>
                        <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div></div></body></html>