<?php
include "db.php";

$id = (int)$_GET['ID_pitanje'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $naslov = $_POST['naslov'];
    $sadrzaj = $_POST['sadrzaj'];

    $stmt = $conn->prepare(
        "UPDATE pitanje SET naslov = ?, sadrzaj = ? WHERE ID_pitanje = ?"
    );
    $stmt->bind_param("ssi", $naslov, $sadrzaj, $id);

    $stmt->execute();

    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM pitanje WHERE ID_pitanje = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$p = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Uredi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h1>Uredi pitanje</h1>

    <form method="POST">

        <div class="mb-3">
            <label>Naslov</label>
            <input type="text"
                   name="naslov"
                   class="form-control"
                   value="<?= htmlspecialchars($p['naslov']) ?>"
                   required>
        </div>

        <div class="mb-3">
            <label>Sadržaj</label>
            <input type="text"
                   name="sadrzaj"
                   class="form-control"
                   value="<?= htmlspecialchars($p['sadrzaj']) ?>"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">Spremi</button>
        <a href="index.php" class="btn btn-secondary">← Natrag</a>

    </form>

</div>

</body>
</html>