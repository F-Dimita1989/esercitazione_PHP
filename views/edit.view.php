<h2>Modifica Utente</h2>

<?php $utente = $utente ?? []; ?>

<form method="POST" action="<?= BASE_URL ?>/update">

    <input type="hidden" name="id" value="<?= $utente['id'] ?>">

    <input name="nome" class="form-control mb-2" value="<?= $utente['nome'] ?>">
    <input name="cognome" class="form-control mb-2" value="<?= $utente['cognome'] ?>">
    <input name="eta" class="form-control mb-2" value="<?= $utente['eta'] ?>">

    <button class="btn btn-success">Aggiorna</button>

</form>