<?php
include 'config/db.php';

$patient_id = $_POST['patient_id'];
$mother = $_POST['mother_condition'];
$baby = $_POST['baby_condition'];
$notes = $_POST['notes'];

$conn->query("INSERT INTO postnatal(patient_id,mother_condition,baby_condition,notes)
              VALUES('$patient_id', '$mother', '$baby', '$notes')");

header("Location: patient_view.php?id=" . $patient_id);
?>
