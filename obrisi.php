<?php
include "db.php";

$id = (int)$_GET['ID_pitanje'];

$stmt = $conn->prepare("DELETE FROM pitanje WHERE ID_pitanje = ?");
$stmt->bind_param("i", $id);

$stmt->execute();

header("Location: index.php");
exit;
?>