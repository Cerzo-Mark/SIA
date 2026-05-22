<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$hh_id = (int)$_GET['id'];
$hh    = $conn->query("SELECT * FROM households WHERE id=$hh_id")->fetch_assoc();
if (!$hh) die("Household not found.");

// Exclude residents already in this household
$existing = $conn->query("SELECT resident_id FROM household_members WHERE household_id=$hh_id");
$exclude  = [];
while($e = $existing->fetch_assoc()) $exclude[] = $e['resident_id'];
$excl_str  = !empty($exclude) ? "AND id NOT IN (" . implode(',', $exclude) . ")" : "";
$residents = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' $excl_str ORDER BY last_name");

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $res_id = (int)$_POST['resident_id'];
    $rel    = sanitize($_POST['relationship']);

    $check = $conn->query("SELECT id FROM household_members WHERE household_id=$hh_id AND resident_id=$res_id");
    if ($check->num_rows > 0) {
        $error = "This resident is already a member of this household.";
    } else {
        $conn->query("INSERT INTO household_members (household_id, resident_id, relationship) VALUES ($hh_id, $res_id, '$rel')");
        // Update member count
        $count = $conn->query("SELECT COUNT(*) as c FROM household_members WHERE household_id=$hh_id")->fetch_assoc()['c'];
        $conn->query("UPDATE households SET total_members=$count WHERE id=$hh_id");
        header("Location: view.php?id=$hh_id");
        exit();
    }
}
?>
<!DOCTYPE html><html><head>
<title>Add Member - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">👤 Add Member to Household — <?= $hh['household_no'] ?></div>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="form-card">
            <form method="POST">
                <div class="form-group">
                    <label>Select Resident *</label>
                    <select name="resident_id" class="form-control" required>
                        <option value="">-- Select Resident --</option>
                        <?php while($r = $residents->fetch_assoc()): ?>
                        <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['resident_id'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Relationship to Head *</label>
                    <select name="relationship" class="form-control" required>
                        <?php foreach(['Spouse','Son','Daughter','Father','Mother','Brother','Sister','Grandparent','Grandchild','Relative','Non-relative'] as $rel): ?>
                        <option><?= $rel ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">➕ Add to Household</button>
                <a href="view.php?id=<?= $hh_id ?>" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div>
</body></html>