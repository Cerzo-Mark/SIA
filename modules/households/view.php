<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$id = (int)$_GET['id'];
$hh = $conn->query("
    SELECT h.*, CONCAT(r.last_name, ', ', r.first_name) as head_name, r.contact_number as head_contact
    FROM households h
    LEFT JOIN residents r ON h.head_resident_id = r.id
    WHERE h.id = $id
")->fetch_assoc();

if (!$hh) die("Household not found.");

$members = $conn->query("
    SELECT hm.*, CONCAT(r.last_name, ', ', r.first_name) as member_name,
           r.gender, r.birthdate, r.occupation, r.id as resident_id_fk, r.resident_id as res_code
    FROM household_members hm
    JOIN residents r ON hm.resident_id = r.id
    WHERE hm.household_id = $id
    ORDER BY hm.relationship ASC
");

$new = isset($_GET['new']) ? true : false;
?>
<!DOCTYPE html><html><head>
<title>View Household - Barangay DBMS</title>
<link rel="stylesheet" href="../../assets/css/style.css">
</head><body><div class="wrapper">
<?php include '../../includes/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <h4>🏛️ Barangay Database Management System</h4>
        <div class="user-info">👤 <?= $_SESSION['full_name'] ?> <a href="../../logout.php">Logout</a></div>
    </div>
    <div class="content">
        <div class="page-title">🏘️ Household Profile</div>

        <?php if ($new): ?>
        <div class="alert alert-success">✅ Household registered successfully!</div>
        <?php endif; ?>

        <div style="display:flex;gap:10px;margin-bottom:15px;">
            <a href="index.php" class="btn btn-secondary btn-sm">← Back to List</a>
            <a href="edit.php?id=<?= $id ?>" class="btn btn-warning btn-sm">✏️ Edit Household</a>
            <a href="add_member.php?id=<?= $id ?>" class="btn btn-primary btn-sm">+ Add Member</a>
        </div>

        <!-- Household Info -->
        <div class="form-card" style="margin-bottom:20px;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:15px;">
                <h3 style="color:#003087;">Household No.: <?= $hh['household_no'] ?></h3>
                <span class="badge badge-<?= $hh['status']=='Active'?'success':'danger' ?>" style="font-size:13px;padding:6px 12px;"><?= $hh['status'] ?></span>
            </div>
            <table style="width:100%;font-size:13px;border-collapse:collapse;">
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;width:22%;border:1px solid #ddd;">House / Unit No.</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;width:28%;"><?= $hh['house_number'] ?: 'N/A' ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;width:22%;border:1px solid #ddd;">Street</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $hh['street'] ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Purok / Zone</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $hh['purok'] ?: 'N/A' ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Housing Type</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $hh['housing_type'] ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Household Head</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $hh['head_name'] ?: 'Not set' ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Head Contact</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $hh['head_contact'] ?: 'N/A' ?></td>
                </tr>
                <tr>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Total Members</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= $hh['total_members'] ?></td>
                    <td style="padding:7px 10px;background:#f0f4f8;font-weight:bold;border:1px solid #ddd;">Date Registered</td>
                    <td style="padding:7px 10px;border:1px solid #ddd;"><?= date('F j, Y', strtotime($hh['created_at'])) ?></td>
                </tr>
            </table>
        </div>

        <!-- Members Table -->
        <div class="table-card">
            <div class="table-header">
                <strong>👨‍👩‍👧 Household Members (<?= $hh['total_members'] ?>)</strong>
                <a href="add_member.php?id=<?= $id ?>" class="btn btn-primary btn-sm">+ Add Member</a>
            </div>
            <table>
                <tr><th>#</th><th>Resident ID</th><th>Name</th><th>Relationship</th><th>Gender</th><th>Birthdate</th><th>Occupation</th><th>Action</th></tr>
                <?php $i = 1; while($m = $members->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++ ?></td>
                    <td><?= $m['res_code'] ?></td>
                    <td>
                        <a href="../residents/view.php?id=<?= $m['resident_id_fk'] ?>" style="color:#003087;font-weight:bold;">
                            <?= $m['member_name'] ?>
                        </a>
                    </td>
                    <td>
                        <?php if ($m['relationship'] === 'Household Head'): ?>
                            <span class="badge badge-info">👤 Household Head</span>
                        <?php else: ?>
                            <?= $m['relationship'] ?>
                        <?php endif; ?>
                    </td>
                    <td><?= $m['gender'] ?></td>
                    <td><?= $m['birthdate'] ? date('M j, Y', strtotime($m['birthdate'])) : 'N/A' ?></td>
                    <td><?= $m['occupation'] ?: 'N/A' ?></td>
                    <td>
                        <?php if ($m['relationship'] !== 'Household Head'): ?>
                        <a href="remove_member.php?hh_id=<?= $id ?>&member_id=<?= $m['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Remove this member from the household?')">Remove</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>
</div></div>
</body></html>