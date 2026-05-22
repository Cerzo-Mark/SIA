<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$residents = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' ORDER BY last_name");
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cert_no = 'CERT-' . date('Y') . '-' . str_pad(rand(1,9999), 4, '0', STR_PAD_LEFT);
    $res_id = (int)$_POST['resident_id'];
    $type = sanitize($_POST['certificate_type']);
    $purpose = sanitize($_POST['purpose']);
    $date = sanitize($_POST['issued_date']);

    $sql = "INSERT INTO certificates (certificate_no, resident_id, certificate_type, purpose, issued_by, issued_date, status)
            VALUES ('$cert_no', $res_id, '$type', '$purpose', {$_SESSION['user_id']}, '$date', 'Issued')";
    if ($conn->query($sql)) {
        $new_id = $conn->insert_id;
        header("Location: print.php?id=$new_id");
        exit();
    } else $error = $conn->error;
}
?>
<!DOCTYPE html><html><head>
<title>Issue Certificate - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">📄 Issue Certificate / Clearance</div>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <div class="form-card">
            <form method="POST">
                <div class="form-row">
                    <div class="form-group"><label>Resident *</label>
                        <select name="resident_id" class="form-control" required>
                            <option value="">-- Select Resident --</option>
                            <?php while($r = $residents->fetch_assoc()): ?>
                            <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['resident_id'] ?>)</option>
                            <?php endwhile; ?>
                        </select></div>
                    <div class="form-group"><label>Certificate Type *</label>
                        <select name="certificate_type" class="form-control">
                            <option>Barangay Clearance</option>
                            <option>Certificate of Residency</option>
                            <option>Certificate of Indigency</option>
                            <option>Business Clearance</option>
                        </select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Date of Issue</label><input type="date" name="issued_date" class="form-control" value="<?= date('Y-m-d') ?>"></div>
                    <div class="form-group"><label>Purpose *</label><input type="text" name="purpose" class="form-control" placeholder="e.g. Employment, Loan application..." required></div>
                </div>
                <button type="submit" class="btn btn-primary">✅ Issue & Print Certificate</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div></body></html>