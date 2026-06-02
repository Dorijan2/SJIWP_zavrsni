<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <title>Popis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<h1>Popis pitanja</h1>

<a href="dodaj.php">➕Dodaj novi</a>

<table class="table">
    <tr>
        <th>Datum</th>
        <th>Naslov</th>
        <th>Sadržaj</th>
        <th>Akcije</th>
    </tr>

<?php
$sql = "SELECT * FROM pitanje ORDER BY datum_objavljivanja";
$rezultat = $conn->query($sql);

while ($red = $rezultat->fetch_assoc()) {
?>

<tr>
    <td><?= $red['datum_objavljivanja'] ?></td>

    <td>
        <a href="detalj.php?ID_pitanje=<?= $red['ID_pitanje'] ?>">
            <?= htmlspecialchars($red['naslov']) ?>
        </a>
    </td>

    <td><?= htmlspecialchars($red['sadrzaj']) ?></td>

<td>
    <a href="uredi.php?ID_pitanje=<?= $red['ID_pitanje'] ?>"
       class="btn btn-sm btn-warning">
        ✏️ Uredi
    </a>

    <a href="obrisi.php?ID_pitanje=<?= $red['ID_pitanje'] ?>"
       class="btn btn-sm btn-danger"
       onclick="return confirm('Sigurno brisati?')">
        🗑️ Obriši
    </a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>