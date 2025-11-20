<?php
// delete_staff.php
session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

$id = intval($_GET['id'] ?? 0);
if($id){
    $conn->query("DELETE FROM staffs WHERE id=$id");
}
header('Location: staffs.php');
exit;
