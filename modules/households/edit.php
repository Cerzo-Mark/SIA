<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$id = (int)$_GET['id'];
$hh = $conn->query("SELECT * FROM households WHERE id=$id")->fetch_assoc();
if (!$hh) die("Household not found.");

$residents = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' ORDER BY last_name");
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $house_no = sanitize($_POST['house_number']);
    $street   = sanitize($_POST['street']);
    $purok    = sanitize($_POST['purok']);
    $head_id  = (int)$_POST['head_resident_id'];
    $housing  = sanitize($_POST['housing_type']);
    $status   = sanitize($_POST['status']);

    $sql = "UPDATE households SET
                house_number='$house_no', street='$street', purok='$purok',
                head_resident_id=$head_id, housing_type='$housing', status='$status'
            WHERE id=$id";

    if ($conn->query($sql)) {
        $success = "Household record updated successfully.";
        $hh = $conn->query("SELECT * FROM households WHERE id=$id")->fetch_assoc();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html><html><head>
<title>Edit Household - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">✏️ Edit Household — <?= $hh['household_no'] ?></div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-row-3">
                    <div class="form-group">
                        <label>House / Unit No.</label>
                        <input type="text" name="house_number" class="form-control" value="<?= $hh['house_number'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Street *</label>
                        <input type="text" name="street" class="form-control" value="<?= $hh['street'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Purok / Zone</label>
                        <input type="text" name="purok" class="form-control" value="<?= $hh['purok'] ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Household Head *</label>
                        <select name="head_resident_id" class="form-control" required>
                            <option value="">-- Select Resident --</option>
                            <?php while($r = $residents->fetch_assoc()): ?>
                            <option value="<?= $r['id'] ?>" <?= $hh['head_resident_id']==$r['id']?'selected':'' ?>>
                                <?= $r['name'] ?> (<?= $r['resident_id'] ?>)
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Housing Type</label>
                        <select name="housing_type" class="form-control">
                            <?php foreach(['Owned','Rented','Shared','Informal Settler'] as $ht): ?>
                            <option <?= $hh['housing_type']==$ht?'selected':'' ?>><?= $ht ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option <?= $hh['status']=='Active'?'selected':'' ?>>Active</option>
                            <option <?= $hh['status']=='Inactive'?'selected':'' ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                <a href="view.php?id=<?= $id ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div>
</body></html>