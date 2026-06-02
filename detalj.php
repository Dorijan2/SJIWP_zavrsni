<?php
include "db.php";

$id = (int)$_GET['ID_pitanje'];

$stmt = $conn->prepare("SELECT * FROM pitanje WHERE ID_pitanje = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$p = $stmt->get_result()->fetch_assoc();

if (!$p) {
    die("Ne postoji zapis.");
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Detalj</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h1><?= htmlspecialchars($p['naslov']) ?></h1>

    <hr>

    <p>
        <strong>Datum objavljivanja:</strong>
        <?= htmlspecialchars($p['datum_objavljivanja']) ?>
    </p>

    <p>
        <strong>Sadržaj:</strong><br>
        <?= nl2br(htmlspecialchars($p['sadrzaj'])) ?>
    </p>

    <br>

    <a href="index.php" class="btn btn-secondary">← Natrag</a>
    <a href="uredi.php?ID_pitanje=<?= $id ?>" class="btn btn-primary">Uredi</a>

</div>

</body>
</html>