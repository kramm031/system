<?php
include 'config/db.php';
$out = [];
$res = $conn->query("SELECT id, name FROM patients ORDER BY name ASC");
while($r = $res->fetch_assoc()) $out[] = $r;
header('Content-Type: application/json; charset=utf-8');
echo json_encode($out);
?>
