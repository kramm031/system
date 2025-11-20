<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include 'config/db.php';

$id = intval($_GET['id'] ?? 0);

// Fetch existing consultation
$sql = "
SELECT * FROM consultations 
WHERE id = $id
";
$con = $conn->query($sql)->fetch_assoc();
if(!$con){ 
    header("Location: consultation_list.php");
    exit;
}

// Fetch patients
$patients = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");

// Fetch staff
$staffs = $conn->query("SELECT id, name, position FROM staffs ORDER BY position ASC");

if(isset($_POST['update'])){
    $patient_id = intval($_POST['patient_id']);
    $staff_id = intval($_POST['staff_id']);
    $reason = $conn->real_escape_string($_POST['reason']);
    $notes = $conn->real_escape_string($_POST['notes']);

    $conn->query("
        UPDATE consultations 
        SET patient_id = $patient_id,
            staff_id = $staff_id,
            reason = '$reason',
            notes = '$notes'
        WHERE id = $id
    ");

    header("Location: consultation_list.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Consultation</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="content">
    <h2>Edit Consultation</h2>

    <form method="POST">

        <label>Select Patient</label>
        <select name="patient_id" required>
            <?php while($p = $patients->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"
                <?= ($p['id'] == $con['patient_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label>Select Staff</label>
        <select name="staff_id" required>
            <?php while($s = $staffs->fetch_assoc()): ?>
            <option value="<?= $s['id'] ?>"
                <?= ($s['id'] == $con['staff_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($s['position']) ?> - <?= htmlspecialchars($s['name']) ?>
            </option>
            <?php endwhile; ?>
        </select>

        <label>Reason</label>
        <textarea name="reason"><?= htmlspecialchars($con['reason']) ?></textarea>

        <label>Notes</label>
        <textarea name="notes"><?= htmlspecialchars($con['notes']) ?></textarea>

        <button class="btn" name="update">Update Consultation</button>
        <a href="consultation_list.php" style="margin-left:10px">Cancel</a>
    </form>
</div>

</body>
</html>
