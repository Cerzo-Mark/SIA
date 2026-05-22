<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$id  = (int)$_GET['id'];
$res = $conn->query("SELECT * FROM residents WHERE id=$id")->fetch_assoc();
if (!$res) die("Resident not found.");

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last    = sanitize($_POST['last_name']);
    $first   = sanitize($_POST['first_name']);
    $mid     = sanitize($_POST['middle_name']);
    $bdate   = sanitize($_POST['birthdate']);
    $gender  = sanitize($_POST['gender']);
    $civil   = sanitize($_POST['civil_status']);
    $addr    = sanitize($_POST['address']);
    $contact = sanitize($_POST['contact_number']);
    $email   = sanitize($_POST['email']);
    $occ     = sanitize($_POST['occupation']);
    $voter   = isset($_POST['is_voter']) ? 1 : 0;
    $status  = sanitize($_POST['status']);

    $sql = "UPDATE residents SET
                last_name='$last', first_name='$first', middle_name='$mid',
                birthdate='$bdate', gender='$gender', civil_status='$civil',
                address='$addr', contact_number='$contact', email='$email',
                occupation='$occ', is_voter=$voter, status='$status'
            WHERE id=$id";

    if ($conn->query($sql)) {
        $success = "Resident record updated successfully.";
        $res = $conn->query("SELECT * FROM residents WHERE id=$id")->fetch_assoc();
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html><html><head>
<title>Edit Resident - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">✏️ Edit Resident — <?= $res['resident_id'] ?></div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-row-3">
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" value="<?= $res['last_name'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" value="<?= $res['first_name'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" class="form-control" value="<?= $res['middle_name'] ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="birthdate" class="form-control" value="<?= $res['birthdate'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" class="form-control">
                            <?php foreach(['Male','Female','Other'] as $g): ?>
                            <option <?= $res['gender']==$g?'selected':'' ?>><?= $g ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Civil Status</label>
                        <select name="civil_status" class="form-control">
                            <?php foreach(['Single','Married','Widowed','Separated'] as $cs): ?>
                            <option <?= $res['civil_status']==$cs?'selected':'' ?>><?= $cs ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Occupation</label>
                        <input type="text" name="occupation" class="form-control" value="<?= $res['occupation'] ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= $res['address'] ?></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" name="contact_number" class="form-control" value="<?= $res['contact_number'] ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="<?= $res['email'] ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Record Status</label>
                        <select name="status" class="form-control">
                            <option <?= $res['status']=='Active'?'selected':'' ?>>Active</option>
                            <option <?= $res['status']=='Inactive'?'selected':'' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="form-group" style="padding-top:30px;">
                        <label>
                            <input type="checkbox" name="is_voter" <?= $res['is_voter']?'checked':'' ?>>
                            Registered Voter
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                <a href="view.php?id=<?= $id ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div>
</body></html>