<?php
session_start();
include 'config/db.php';

// KUKUNIN ANG LAHAT NG FIELDS
$patient_id       = $_POST['patient_id'];

$name             = $_POST['name'];
$mobile           = $_POST['mobile'];
$address          = $_POST['address'];
$birthday         = $_POST['birthday'];
$age              = $_POST['age'];
$sex              = $_POST['sex'];
$occupation       = $_POST['occupation'];
$weight           = $_POST['weight'];
$height           = $_POST['height'];

$age_menarche     = $_POST['age_menarche'];
$age_menopause    = $_POST['age_menopause'];
$lmp              = $_POST['lmp'];
$pmp              = $_POST['pmp'];

$mens_freq        = $_POST['mens_freq'];
$mens_duration    = $_POST['mens_duration'];
$mens_amount      = $_POST['mens_amount'];
$mens_pattern     = $_POST['mens_pattern'];

$sexually_active  = $_POST['sexually_active'];
$contraception    = $_POST['contraception'];
$ob_history       = $_POST['ob_history'];


// SQL INSERT
$sql = "INSERT INTO prenatal (
        patient_id, 
        name, mobile, address, birthday, age, sex, occupation, weight, height,
        age_menarche, age_menopause, lmp, pmp,
        mens_freq, mens_duration, mens_amount, mens_pattern,
        sexually_active, contraception, ob_history
    )
    VALUES (
        '$patient_id',
        '$name', '$mobile', '$address', '$birthday', '$age', '$sex', '$occupation', '$weight', '$height',
        '$age_menarche', '$age_menopause', '$lmp', '$pmp',
        '$mens_freq', '$mens_duration', '$mens_amount', '$mens_pattern',
        '$sexually_active', '$contraception', '$ob_history'
    )";

// EXECUTE
if ($conn->query($sql)) {
    header("Location: patient_view.php?id=".$patient_id);
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
