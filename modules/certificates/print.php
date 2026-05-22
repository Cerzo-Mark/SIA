<?php
require_once '../../config/db.php';
define('BASE_URL', '/barangay_system/');
if (!isLoggedIn()) redirect('login.php');

$id = (int)$_GET['id'];
$cert = $conn->query("SELECT c.*, r.first_name, r.last_name, r.middle_name, r.address, r.birthdate, r.civil_status, u.full_name as issued_by_name
    FROM certificates c
    JOIN residents r ON c.resident_id = r.id
    JOIN users u ON c.issued_by = u.id
    WHERE c.id = $id")->fetch_assoc();
if (!$cert) die("Certificate not found.");
?>
<!DOCTYPE html><html><head>
<title>Print Certificate</title>
<style>
body { font-family: 'Times New Roman', serif; margin: 0; padding: 20px; }
.cert-wrapper { max-width: 750px; margin: auto; border: 3px double #003087; padding: 40px; }
.cert-header { text-align: center; margin-bottom: 20px; }
.cert-header img { width: 70px; }
.cert-header h3 { color: #003087; font-size: 13px; margin: 5px 0; }
.cert-header h2 { font-size: 18px; color: #003087; margin: 5px 0; }
.cert-no { text-align: right; font-size: 12px; color: #555; margin-bottom: 15px; }
.cert-title { text-align: center; font-size: 20px; font-weight: bold; text-transform: uppercase; margin: 25px 0; letter-spacing: 3px; text-decoration: underline; }
.cert-body { line-height: 2; font-size: 13px; text-align: justify; margin: 20px 0; }
.cert-body strong { text-decoration: underline; }
.cert-footer { margin-top: 50px; display: flex; justify-content: space-between; }
.sig-block { text-align: center; width: 200px; }
.sig-block .sig-line { border-top: 1px solid #000; margin-top: 50px; padding-top: 5px; font-size: 12px; }
.no-print { text-align: center; margin-bottom: 20px; }
@media print { .no-print { display: none; } }
</style>
</head><body>
<div class="no-print">
    <button onclick="window.print()" style="padding:10px 25px;background:#003087;color:#fff;border:none;border-radius:4px;cursor:pointer;font-size:14px;">🖨️ Print Certificate</button>
    <a href="index.php" style="margin-left:10px;font-size:13px;">← Back to List</a>
</div>
<div class="cert-wrapper">
    <div class="cert-header">
        <h3>Republic of the Philippines<br>City of Pateros<br>BARANGAY STO. ROSARIO SILANGAN</h3>
        <h2>Office of the Barangay Captain</h2>
    </div>
    <div class="cert-no">Certificate No.: <strong><?= $cert['certificate_no'] ?></strong></div>
    <div class="cert-title"><?= $cert['certificate_type'] ?></div>
    <div class="cert-body">
        <p>TO WHOM IT MAY CONCERN:</p><br>
        <p>This is to certify that <strong><?= strtoupper($cert['last_name'] . ', ' . $cert['first_name'] . ' ' . $cert['middle_name']) ?></strong>, of legal age, <?= $cert['civil_status'] ?>, and a bonafide resident of <strong><?= $cert['address'] ?></strong>, is personally known to this office and has been residing in this barangay for quite some time.</p><br>
        <p>This certification is issued upon the request of the above-named person for the purpose of <strong><?= strtoupper($cert['purpose']) ?></strong> and for whatever legal intent this may serve.</p><br>
        <p>Issued this <strong><?= date('jS day of F, Y', strtotime($cert['issued_date'])) ?></strong> at Barangay Sto. Rosario Silangan, Pateros, Metro Manila.</p>
    </div>
    <div class="cert-footer">
        <div class="sig-block">
            <div class="sig-line">Requesting Party<br><?= strtoupper($cert['last_name'] . ', ' . $cert['first_name']) ?></div>
        </div>
        <div class="sig-block">
            <div class="sig-line">Barangay Captain<br>Barangay Sto. Rosario Silangan</div>
        </div>
    </div>
</div>
</body></html>