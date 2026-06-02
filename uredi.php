<?php
include "db.php";

$id = (int)$_GET['ID_pitanje'];

$stmt = $conn->prepare("SELECT * FROM pitanje WHERE ID_pitanje = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$p = $stmt->get_result()->fetch_assoc();

if (!$p) {
    die("Pitanje ne postoji.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $naslov = trim($_POST['naslov']);
    $sadrzaj = trim($_POST['sadrzaj']);

    $stmt = $conn->prepare(
        "UPDATE pitanje
         SET naslov = ?, sadrzaj = ?
         WHERE ID_pitanje = ?"
    );

    $stmt->bind_param("ssi", $naslov, $sadrzaj, $id);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>

<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Uredi pitanje</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
    }

    .card {
        margin-top: 30px;
        border: none;
        box-shadow: 0 0 15px rgba(0,0,0,.08);
    }

    .card-header {
        background: #ffc107;
        color: #000;
        font-weight: 600;
    }
</style>


</head>

<body>

<div class="container py-4">

<div class="card">
    <div class="card-header">
        ✏️ Uređivanje pitanja
    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label for="naslov" class="form-label">
                    Naslov
                </label>

                <input
                    type="text"
                    id="naslov"
                    name="naslov"
                    class="form-control"
                    value="<?= htmlspecialchars($p['naslov']) ?>"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mb-3">
                <label for="sadrzaj" class="form-label">
                    Sadržaj
                </label>

                <textarea
                    id="sadrzaj"
                    name="sadrzaj"
                    class="form-control"
                    rows="6"
                    required
                ><?= htmlspecialchars($p['sadrzaj']) ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    💾 Spremi promjene
                </button>

                <a href="detalj.php?ID_pitanje=<?= $id ?>"
                   class="btn btn-info text-white">
                    👁 Pregled
                </a>

                <a href="index.php"
                   class="btn btn-secondary">
                    Odustani
                </a>
            </div>

        </form>

    </div>
</div>
```

</div>

</body>
</html>
```
