<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$residents = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' ORDER BY last_name");
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $blot_no    = 'BLT-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $comp_id    = (int)$_POST['complainant_id'];
    $respondent = sanitize($_POST['respondent_name']);
    $inc_type   = sanitize($_POST['incident_type']);
    $inc_date   = sanitize($_POST['incident_date']);
    $inc_loc    = sanitize($_POST['incident_location']);
    $narrative  = sanitize($_POST['narrative']);
    $handler    = $_SESSION['user_id'];

    $sql = "INSERT INTO blotter
                (blotter_no, complainant_id, respondent_name, incident_type, incident_date, incident_location, narrative, handled_by, status)
            VALUES
                ('$blot_no', $comp_id, '$respondent', '$inc_type', '$inc_date', '$inc_loc', '$narrative', $handler, 'Filed')";

    if ($conn->query($sql)) {
        $success = "Blotter case filed successfully. Case No.: <strong>$blot_no</strong>";
    } else {
        $error = "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html><html><head>
<title>File Blotter - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">📋 File Blotter Case</div>

        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div style="background:#f0f4f8;padding:10px 15px;border-left:4px solid #003087;margin-bottom:20px;font-size:13px;color:#003087;">
                    ℹ️ All blotter entries are official records. Ensure all information is accurate before submitting.
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Complainant (Resident) *</label>
                        <select name="complainant_id" class="form-control" required>
                            <option value="">-- Select Resident --</option>
                            <?php while($r = $residents->fetch_assoc()): ?>
                            <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['resident_id'] ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Respondent Name *</label>
                        <input type="text" name="respondent_name" class="form-control" placeholder="Full name of respondent" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Incident Type *</label>
                        <select name="incident_type" class="form-control" required>
                            <option value="">-- Select Type --</option>
                            <option>Physical Assault</option>
                            <option>Verbal Abuse / Harassment</option>
                            <option>Theft / Robbery</option>
                            <option>Property Damage</option>
                            <option>Noise Complaint</option>
                            <option>Domestic Violence</option>
                            <option>Trespassing</option>
                            <option>Illegal Parking</option>
                            <option>Threat / Intimidation</option>
                            <option>Estafa / Fraud</option>
                            <option>Community Disturbance</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date of Incident *</label>
                        <input type="date" name="incident_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Location of Incident *</label>
                    <input type="text" name="incident_location" class="form-control" placeholder="Street, area, or specific location" required>
                </div>

                <div class="form-group">
                    <label>Narrative / Details *</label>
                    <textarea name="narrative" class="form-control" rows="5"
                        placeholder="Describe the incident in detail. Include what happened, when, where, and any witnesses." required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">📋 File Blotter Case</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div>
</body></html>