<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res_id = 'RES-' . date('Y') . '-' . str_pad(rand(1,9999), 4, '0', STR_PAD_LEFT);
    $last = sanitize($_POST['last_name']);
    $first = sanitize($_POST['first_name']);
    $mid = sanitize($_POST['middle_name']);
    $bdate = sanitize($_POST['birthdate']);
    $gender = sanitize($_POST['gender']);
    $civil = sanitize($_POST['civil_status']);
    $addr = sanitize($_POST['address']);
    $contact = sanitize($_POST['contact_number']);
    $email = sanitize($_POST['email']);
    $occ = sanitize($_POST['occupation']);
    $voter = isset($_POST['is_voter']) ? 1 : 0;

    $sql = "INSERT INTO residents (resident_id, last_name, first_name, middle_name, birthdate, gender, civil_status, address, contact_number, email, occupation, is_voter)
            VALUES ('$res_id','$last','$first','$mid','$bdate','$gender','$civil','$addr','$contact','$email','$occ',$voter)";
    if ($conn->query($sql)) $success = "Resident added successfully! ID: $res_id";
    else $error = "Error: " . $conn->error;
}
?>
<!DOCTYPE html><html><head>
<title>Add Resident - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar"><h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">👤 Add New Resident</div>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
        <div class="form-card">
            <form method="POST">
                <div class="form-row-3">
                    <div class="form-group"><label>Last Name *</label><input type="text" name="last_name" class="form-control" required></div>
                    <div class="form-group"><label>First Name *</label><input type="text" name="first_name" class="form-control" required></div>
                    <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name" class="form-control"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Date of Birth</label><input type="date" name="birthdate" class="form-control"></div>
                    <div class="form-group"><label>Gender</label>
                        <select name="gender" class="form-control"><option>Male</option><option>Female</option><option>Other</option></select></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label>Civil Status</label>
                        <select name="civil_status" class="form-control"><option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option></select></div>
                    <div class="form-group"><label>Occupation</label><input type="text" name="occupation" class="form-control"></div>
                </div>
                <div class="form-group"><label>Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
                <div class="form-row">
                    <div class="form-group"><label>Contact Number</label><input type="text" name="contact_number" class="form-control"></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
                </div>
                <div class="form-group"><label><input type="checkbox" name="is_voter"> Registered Voter</label></div>
                <button type="submit" class="btn btn-primary">💾 Save Resident</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div></body></html>