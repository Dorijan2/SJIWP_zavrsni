<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $naslov = trim($_POST['naslov']);
    $sadrzaj = trim($_POST['sadrzaj']);

    $stmt = $conn->prepare("INSERT INTO pitanje (naslov, sadrzaj) VALUES (?, ?)");
    $stmt->bind_param("ss", $naslov, $sadrzaj);
    $stmt->execute();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Dodaj pitanje</title>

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
            background: #198754;
            color: white;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container py-4">

    <div class="card">
        <div class="card-header">
            ➕ Dodavanje novog pitanja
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
                    ></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        💾 Spremi
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Odustani
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>