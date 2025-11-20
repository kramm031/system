<?php
// simple delete by id
include 'config/db.php';
$id = intval($_GET['id'] ?? 0);
if($id){
    $conn->query("DELETE FROM patients WHERE id=$id");
}
header('Location: patients.php');
exit;
?>
