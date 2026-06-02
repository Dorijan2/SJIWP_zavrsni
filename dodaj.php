<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $naslov = $_POST['naslov'];
    $sadrzaj = $_POST['sadrzaj'];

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
    <title>Dodaj</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h1>Dodaj pitanje</h1>

    <form method="POST">

        <div class="mb-3">
            <label>Naslov</label>
            <input type="text" name="naslov" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Sadržaj</label>
            <input type="text" name="sadrzaj" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Spremi</button>
        <a href="index.php" class="btn btn-secondary">← Natrag</a>

    </form>

</div>

</body>
</html>