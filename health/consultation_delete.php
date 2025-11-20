<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include 'config/db.php';

$id = intval($_GET['id']);
$conn->query("DELETE FROM consultations WHERE id=$id");

header("Location: consultation_list.php");
exit;
