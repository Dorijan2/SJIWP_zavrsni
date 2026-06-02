<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Popis pitanja</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .card {
            margin-top: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,.08);
        }

        .table td {
            vertical-align: middle;
        }

        .naslov-link {
            text-decoration: none;
            font-weight: 600;
        }

        .naslov-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="mb-0">📋 Popis pitanja</h1>

        <a href="dodaj.php" class="btn btn-success">
            ➕ Dodaj novo pitanje
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <table class="table table-striped table-hover">
                <thead class="table-dark">
                <tr>
                    <th>Datum</th>
                    <th>Naslov</th>
                    <th>Sadržaj</th>
                    <th width="180">Akcije</th>
                </tr>
                </thead>

                <tbody>

                <?php
                $sql = "SELECT * FROM pitanje ORDER BY datum_objavljivanja DESC";
                $rezultat = $conn->query($sql);

                while ($red = $rezultat->fetch_assoc()) {
                ?>

                <tr>
                    <td>
                        <?= date("d.m.Y.", strtotime($red['datum_objavljivanja'])) ?>
                    </td>

                    <td>
                        <a class="naslov-link"
                           href="detalj.php?ID_pitanje=<?= $red['ID_pitanje'] ?>">
                            <?= htmlspecialchars($red['naslov']) ?>
                        </a>
                    </td>

                    <td>
                        <?= htmlspecialchars(substr($red['sadrzaj'], 0, 80)) ?>
                        <?= strlen($red['sadrzaj']) > 80 ? '...' : '' ?>
                    </td>

                    <td>
                        <a href="uredi.php?ID_pitanje=<?= $red['ID_pitanje'] ?>"
                           class="btn btn-warning btn-sm">
                            ✏️ Uredi
                        </a>

                        <a href="obrisi.php?ID_pitanje=<?= $red['ID_pitanje'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Sigurno želite obrisati pitanje?')">
                            🗑️ Obriši
                        </a>
                    </td>
                </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>

</body>
</html>