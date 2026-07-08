<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../core/session.php';
?>

<div class="container mt-4">

    <?php $view = $view ?? null; ?>

    <?php if (\Session::has('success')) { ?>
        <div class="alert alert-success">
            <?= \Session::get('success') ?>
        </div>
        <?php \Session::remove('success'); ?>
    <?php } ?>

    <?php if (\Session::has('error')) { ?>
        <div class="alert alert-danger">
            <?= \Session::get('error') ?>
        </div>
        <?php \Session::remove('error'); ?>
    <?php } ?>

    <?php if ($view) { require $view; } ?>

</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>