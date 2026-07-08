<?php

session_start();
require_once '../config/db.php';

$errori = [];

/*
|--------------------------------------------------------------------------
| 1. Recupero dati
|--------------------------------------------------------------------------
*/

$nome = trim($_POST["nome"] ?? '');
$cognome = trim($_POST["cognome"] ?? '');
$eta = $_POST["eta"] ?? '';

/*
|--------------------------------------------------------------------------
| 2. VALIDAZIONE
|--------------------------------------------------------------------------
*/

// Nome
if (empty($nome)) {
    $errori[] = "Il nome è obbligatorio";
} elseif (strlen($nome) < 3) {
    $errori[] = "Il nome deve avere almeno 3 caratteri";
}

// Cognome
if (empty($cognome)) {
    $errori[] = "Il cognome è obbligatorio";
} elseif (strlen($cognome) < 3) {
    $errori[] = "Il cognome deve avere almeno 3 caratteri";
}

// Età
if ($eta === '' || !is_numeric($eta)) {
    $errori[] = "L'età deve essere un numero";
} elseif ($eta < 0 || $eta > 120) {
    $errori[] = "L'età deve essere tra 0 e 120";
}

/*
|--------------------------------------------------------------------------
| 3. Se ci sono errori → torna indietro
|--------------------------------------------------------------------------
*/

if (!empty($errori)) {

    $_SESSION["errori"] = $errori;

    header("Location: ../index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| 4. INSERIMENTO DATABASE
|--------------------------------------------------------------------------
*/

$sql = "INSERT INTO utenti (nome, cognome, eta)
        VALUES (:nome, :cognome, :eta)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(":nome", $nome);
$stmt->bindParam(":cognome", $cognome);
$stmt->bindParam(":eta", $eta);

$stmt->execute();

/*
|--------------------------------------------------------------------------
| 5. SUCCESSO
|--------------------------------------------------------------------------
*/

$_SESSION["successo"] = "Utente inserito correttamente";

header("Location: ../index.php");
exit;