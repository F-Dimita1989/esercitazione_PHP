<?php

require 'config/db.php';

/*
|--------------------------------------------------------------------------
| Se il form è stato inviato
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $nome = $_POST["nome"];
    $cognome = $_POST["cognome"];
    $eta = $_POST["eta"];

    $sql = "UPDATE utenti
            SET
                nome = :nome,
                cognome = :cognome,
                eta = :eta
            WHERE id = :id";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":nome", $nome);
    $stmt->bindParam(":cognome", $cognome);
    $stmt->bindParam(":eta", $eta);
    $stmt->bindParam(":id", $id);

    $stmt->execute();

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| Recupera l'utente da modificare
|--------------------------------------------------------------------------
*/

if (!isset($_GET["id"])) {
    die("Utente non trovato.");
}

$id = $_GET["id"];

$sql = "SELECT * FROM utenti
        WHERE id = :id";

$stmt = $conn->prepare($sql);

$stmt->bindParam(":id", $id);

$stmt->execute();

$utente = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$utente) {
    die("Utente inesistente.");
}

?>

<!DOCTYPE html>

<html lang="it">

<head>

    <meta charset="UTF-8">

    <title>Modifica utente</title>

</head>

<body>

<h1>Modifica utente</h1>

<form method="POST">

    <input
        type="hidden"
        name="id"
        value="<?= $utente["id"] ?>">

    <label>Nome</label><br>

    <input
        type="text"
        name="nome"
        value="<?= $utente["nome"] ?>"
        required>

    <br><br>

    <label>Cognome</label><br>

    <input
        type="text"
        name="cognome"
        value="<?= $utente["cognome"] ?>"
        required>

    <br><br>

    <label>Età</label><br>

    <input
        type="number"
        name="eta"
        value="<?= $utente["eta"] ?>"
        required>

    <br><br>

    <button type="submit">

        Salva modifiche

    </button>

    <a href="index.php">

        Annulla

    </a>

</form>

</body>

</html>