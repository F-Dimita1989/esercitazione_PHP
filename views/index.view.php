<h1 class="text-center mb-4">Gestione Utenti</h1>

<?php $utenti = $utenti ?? []; ?>

<form method="POST" action="<?= BASE_URL ?>/store" class="mb-4">

    <input name="nome" class="form-control mb-2" placeholder="Nome">
    <input name="cognome" class="form-control mb-2" placeholder="Cognome">
    <input name="eta" class="form-control mb-2" placeholder="Età">

    <button class="btn btn-primary">Salva</button>

</form>

<table class="table table-striped">

    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Cognome</th>
        <th>Età</th>
        <th>Azioni</th>
    </tr>

    <?php foreach ($utenti as $u) { ?>

        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['cognome']) ?></td>
            <td><?= $u['eta'] ?></td>
            <td>
                <a class="btn btn-warning btn-sm"
                   href="<?= BASE_URL ?>/edit/<?= $u['id'] ?>">
                    Modifica
                </a>

                <a class="btn btn-danger btn-sm"
                   href="<?= BASE_URL ?>/delete/<?= $u['id'] ?>">
                    Elimina
                </a>
            </td>
        </tr>

    <?php } ?>

</table>