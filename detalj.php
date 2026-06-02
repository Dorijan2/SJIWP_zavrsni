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
    <title><?= htmlspecialchars($p['naslov']) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            margin-top: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,.08);
            border: none;
        }

        .datum {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .sadrzaj {
            white-space: pre-line;
            line-height: 1.8;
            font-size: 1.05rem;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="card">
        <div class="card-body p-4">

            <h1 class="mb-3">
                <?= htmlspecialchars($p['naslov']) ?>
            </h1>

            <p class="datum mb-4">
                📅 Objavljeno:
                <?= date("d.m.Y.", strtotime($p['datum_objavljivanja'])) ?>
            </p>

            <hr>

            <div class="sadrzaj mt-4">
                <?= nl2br(htmlspecialchars($p['sadrzaj'])) ?>
            </div>

            <hr class="mt-4">

            <div class="d-flex gap-2">
                <a href="uredi.php?ID_pitanje=<?= $id ?>"
                   class="btn btn-warning">
                    ✏️ Uredi
                </a>

                <a href="obrisi.php?ID_pitanje=<?= $id ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Sigurno želite obrisati pitanje?')">
                    🗑️ Obriši
                </a>

                <a href="index.php"
                   class="btn btn-secondary ms-auto">
                    ← Natrag
                </a>
            </div>

        </div>
    </div>

</div>

</body>
</html>