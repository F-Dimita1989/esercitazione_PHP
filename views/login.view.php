<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Login</h2>

    <form method="POST" action="<?= BASE_URL ?>/login">

        <input name="user" class="form-control mb-2" placeholder="Username">
        <input name="pass" type="password" class="form-control mb-2" placeholder="Password">

        <button class="btn btn-primary">Login</button>

    </form>

</div>

</body>
</html>