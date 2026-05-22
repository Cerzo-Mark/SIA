<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$residents = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' ORDER BY last_name");
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hh_no    = 'HH-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    $house_no = sanitize($_POST['house_number']);
    $street   = sanitize($_POST['street']);
    $purok    = sanitize($_POST['purok']);
    $head_id  = (int)$_POST['head_resident_id'];
    $housing  = sanitize($_POST['housing_type']);

    $sql = "INSERT INTO households (household_no, house_number, street, purok, head_resident_id, housing_type)
            VALUES ('$hh_no', '$house_no', '$street', '$purok', $head_id, '$housing')";

    if ($conn->query($sql)) {
        $new_id = $conn->insert_id;

        // Auto-add head as first member
        if ($head_id) {
            $conn->query("INSERT INTO household_members (household_id, resident_id, relationship)
                          VALUES ($new_id, $head_id, 'Household Head')");
            $conn->query("UPDATE households SET total_members=1 WHERE id=$new_id");
        }

        // Add additional members if submitted
        if (!empty($_POST['member_ids'])) {
            foreach ($_POST['member_ids'] as $i => $mid) {
                $mid = (int)$mid;
                $rel = sanitize($_POST['member_relations'][$i]);
                if ($mid && $mid != $head_id) {
                    $conn->query("INSERT INTO household_members (household_id, resident_id, relationship)
                                  VALUES ($new_id, $mid, '$rel')");
                }
            }
            // Update member count
            $count = $conn->query("SELECT COUNT(*) as c FROM household_members WHERE household_id=$new_id")->fetch_assoc()['c'];
            $conn->query("UPDATE households SET total_members=$count WHERE id=$new_id");
        }

        header("Location: view.php?id=$new_id&new=1");
        exit();
    } else {
        $error = "Error: " . $conn->error;
    }
}

// Re-fetch for member dropdowns
$res_list = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' ORDER BY last_name");
?>
<!DOCTYPE html><html><head>
<title>Add Household - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
<style>
.member-row { display:flex; gap:10px; margin-bottom:8px; align-items:center; }
.member-row select { flex:2; }
.member-row input  { flex:1; }
.member-row button { padding:6px 10px; background:#c0392b; color:#fff; border:none; border-radius:4px; cursor:pointer; }
</style>
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">🏘️ Add New Household</div>

        <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

        <div class="form-card">
            <form method="POST" id="hhForm">

                <div style="background:#f0f4f8;padding:10px 15px;border-left:4px solid #003087;margin-bottom:20px;font-size:13px;">
                    ℹ️ A household groups residents living at the same address. Add the head first, then additional members.
                </div>

                <!-- Address -->
                <div style="font-weight:bold;color:#003087;margin-bottom:10px;font-size:13px;">📍 Household Address</div>
                <div class="form-row-3">
                    <div class="form-group">
                        <label>House / Unit No.</label>
                        <input type="text" name="house_number" class="form-control" placeholder="e.g. 123">
                    </div>
                    <div class="form-group">
                        <label>Street / Barangay Road *</label>
                        <input type="text" name="street" class="form-control" required placeholder="e.g. Rizal St.">
                    </div>
                    <div class="form-group">
                        <label>Purok / Zone</label>
                        <input type="text" name="purok" class="form-control" placeholder="e.g. Purok 1">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Housing Type</label>
                        <select name="housing_type" class="form-control">
                            <option>Owned</option>
                            <option>Rented</option>
                            <option>Shared</option>
                            <option>Informal Settler</option>
                        </select>
                    </div>
                </div>

                <!-- Household Head -->
                <div style="font-weight:bold;color:#003087;margin:15px 0 10px;font-size:13px;">👤 Household Head</div>
                <div class="form-group">
                    <label>Select Household Head *</label>
                    <select name="head_resident_id" class="form-control" required>
                        <option value="">-- Select Resident --</option>
                        <?php while($r = $residents->fetch_assoc()): ?>
                        <option value="<?= $r['id'] ?>"><?= $r['name'] ?> (<?= $r['resident_id'] ?>)</option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Additional Members -->
                <div style="font-weight:bold;color:#003087;margin:15px 0 10px;font-size:13px;">👨‍👩‍👧 Additional Members</div>
                <div id="membersContainer"></div>
                <button type="button" onclick="addMemberRow()" class="btn btn-secondary btn-sm" style="margin-bottom:20px;">+ Add Member</button>

                <br>
                <button type="submit" class="btn btn-primary">💾 Save Household</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div></div>

<script>
// Build resident options once from PHP
const residentOptions = `
    <option value="">-- Select Resident --</option>
    <?php
    $res_list2 = $conn->query("SELECT id, resident_id, CONCAT(last_name, ', ', first_name) as name FROM residents WHERE status='Active' ORDER BY last_name");
    while($r = $res_list2->fetch_assoc()) {
        echo "<option value='{$r['id']}'>{$r['name']} ({$r['resident_id']})</option>";
    }
    ?>
`;

const relationships = ['Spouse','Son','Daughter','Father','Mother','Brother','Sister','Grandparent','Grandchild','Relative','Non-relative'];

function addMemberRow() {
    const container = document.getElementById('membersContainer');
    const div = document.createElement('div');
    div.className = 'member-row';
    div.innerHTML = `
        <select name="member_ids[]" class="form-control">${residentOptions}</select>
        <select name="member_relations[]" class="form-control">
            ${relationships.map(r => `<option>${r}</option>`).join('')}
        </select>
        <button type="button" onclick="this.parentElement.remove()">✕</button>
    `;
    container.appendChild(div);
}
</script>
</body></html>