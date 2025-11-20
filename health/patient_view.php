<?php
session_start();
include 'config/db.php';

$id = $_GET['id'];

// Fetch patient info
$patient = $conn->query("SELECT * FROM patients WHERE id=$id")->fetch_assoc();

// Fetch prenatal & postnatal data
$prenatal = $conn->query("SELECT * FROM prenatal WHERE patient_id=$id ORDER BY id DESC");
$postnatal = $conn->query("SELECT * FROM postnatal WHERE patient_id=$id ORDER BY id DESC");
?>
<html>
<head>
<link rel="stylesheet" href="assets/style.css">
<style>
.tab-btn { padding:10px; margin-right:5px; background:#eee; cursor:pointer; border:none; }
.active { background:#0c6; color:white; }
.box { border:1px solid #ddd; padding:10px; margin:10px 0; }
</style>
</head>
<body>

<?php include 'sidebar.php'; ?>
<div class="content">
<h2>Patient Profile: <?= $patient['name'] ?></h2>
<p>Age: <?= $patient['age'] ?></p>

<!-- TAB BUTTONS -->
<button class="tab-btn active" onclick="showTab('prenatal')">Prenatal</button>
<button class="tab-btn" onclick="showTab('postnatal')">Postnatal</button>

<hr>

<!-- PRENATAL TAB (NEW DESIGN) -->
<div id="prenatal" class="box">

<h3>Prenatal Information</h3>

<table>
<tr><th>Field</th><th>Details</th></tr>

<?php while($p = $prenatal->fetch_assoc()): ?>
<tr><td>Name</td><td><?= $p['name'] ?></td></tr>
<tr><td>Mobile/Tel</td><td><?= $p['mobile'] ?></td></tr>
<tr><td>Address</td><td><?= $p['address'] ?></td></tr>
<tr><td>Birthday</td><td><?= $p['birthday'] ?></td></tr>
<tr><td>Age</td><td><?= $p['age'] ?></td></tr>
<tr><td>Sex</td><td><?= $p['sex'] ?></td></tr>
<tr><td>Occupation</td><td><?= $p['occupation'] ?></td></tr>
<tr><td>Weight</td><td><?= $p['weight'] ?></td></tr>
<tr><td>Height</td><td><?= $p['height'] ?></td></tr>

<tr><td>Age at Menarche</td><td><?= $p['age_menarche'] ?></td></tr>
<tr><td>Age at Menopause</td><td><?= $p['age_menopause'] ?></td></tr>
<tr><td>LMP</td><td><?= $p['lmp'] ?></td></tr>
<tr><td>PMP</td><td><?= $p['pmp'] ?></td></tr>

<tr><td>Menstrual Frequency</td><td><?= $p['mens_freq'] ?> days</td></tr>
<tr><td>Menstrual Duration</td><td><?= $p['mens_duration'] ?> days</td></tr>
<tr><td>Menstrual Amount</td><td><?= $p['mens_amount'] ?></td></tr>
<tr><td>Menstrual Pattern</td><td><?= $p['mens_pattern'] ?></td></tr>

<tr><td>Sexually Active</td><td><?= $p['sexually_active'] ?></td></tr>
<tr><td>Contraception Used</td><td><?= $p['contraception'] ?></td></tr>

<tr><td>OB History (P____)</td><td><?= $p['ob_history'] ?></td></tr>
<?php endwhile; ?>

</table>

<h3>Add Prenatal Record</h3>
<form method="POST" action="prenatal_add.php">
    <input type="hidden" name="patient_id" value="<?= $id ?>">

    <input name="name" placeholder="Name" required>
    <input name="mobile" placeholder="Mobile / Tel" required>
    <input name="address" placeholder="Address">
    <input type="date" name="birthday">
    <input name="age" placeholder="Age">
    <input name="sex" placeholder="Sex">
    <input name="occupation" placeholder="Occupation">
    <input name="weight" placeholder="Weight">
    <input name="height" placeholder="Height">

    <input name="age_menarche" placeholder="Age at Menarche">
    <input name="age_menopause" placeholder="Age at Menopause">
    <input name="lmp" placeholder="LMP">
    <input name="pmp" placeholder="PMP">

    <input name="mens_freq" placeholder="Menstrual Frequency (days)">
    <input name="mens_duration" placeholder="Menstrual Duration (days)">
    <input name="mens_amount" placeholder="Menstrual Amount">
    <input name="mens_pattern" placeholder="Menstrual Pattern (Regular/Irregular)">

    <input name="sexually_active" placeholder="Sexually Active (Yes/No)">
    <input name="contraception" placeholder="Contraception Used">
    <input name="ob_history" placeholder="OB History (P____)">

    <button>Add Prenatal</button>
</form>


</div>


<!-- POSTNATAL TAB -->
<div id="postnatal" class="box" style="display:none;">
 <h3>Postnatal Records</h3>

 <table>
 <tr>
  <th>Mother Condition</th>
  <th>Baby Condition</th>
  <th>Notes</th>
  <th>Date</th>
 </tr>

 <?php while($p = $postnatal->fetch_assoc()): ?>
 <tr>
  <td><?= $p['mother_condition'] ?></td>
  <td><?= $p['baby_condition'] ?></td>
  <td><?= $p['notes'] ?></td>
  <td><?= $p['date_created'] ?></td>
</tr>
<?php endwhile; ?>
 </table>

 <h3>Add Postnatal Record</h3>
  <form method="POST" action="postnatal_add.php">
  <input type="hidden" name="patient_id" value="<?= $id ?>">
  <textarea name="mother_condition" placeholder="Mother Condition" required></textarea>
  <textarea name="baby_condition" placeholder="Baby Condition" required></textarea>
  <textarea name="notes" placeholder="Notes"></textarea>
  <button>Add Postnatal</button>
 </form>
</div>

<script>
function showTab(tab){
  document.getElementById("prenatal").style.display = "none";
  document.getElementById("postnatal").style.display = "none";
  document.querySelectorAll(".tab-btn").forEach(btn=>btn.classList.remove("active"));

  document.getElementById(tab).style.display = "block";
  event.target.classList.add("active");
}
</script>

</body>
</html>
