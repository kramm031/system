<?php
session_start();
if(!isset($_SESSION['staff'])) header("Location: login.php");
include "config/db.php";

$id = intval($_GET['id']);
$conn->query("DELETE FROM appointments WHERE id=$id");

header("Location: appointments.php");
exit;
