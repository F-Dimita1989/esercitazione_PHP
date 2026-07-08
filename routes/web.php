<?php

require_once __DIR__ . '/../core/router.php';
require_once __DIR__ . '/../controllers/UtenteController.php';
require_once __DIR__ . '/../controllers/authController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

$router = new \Router();

$utente = new \UtenteController($conn);
$auth = new \AuthController();

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

$router->get('login', fn() => $auth->loginForm());
$router->post('login', fn() => $auth->login());
$router->get('logout', fn() => $auth->logout());

/*
|--------------------------------------------------------------------------
| UTENTI (PROTETTO)
|--------------------------------------------------------------------------
*/

$router->get('', fn() => $utente->index(), \AuthMiddleware::class);
$router->post('store', fn() => $utente->store(), \AuthMiddleware::class);
$router->get('delete/{id}', function ($id) use ($utente) {
	$_GET['id'] = $id;
	$utente->delete();
}, \AuthMiddleware::class);
$router->get('edit/{id}', function ($id) use ($utente) {
	$_GET['id'] = $id;
	$utente->edit();
}, \AuthMiddleware::class);
$router->post('update', fn() => $utente->update(), \AuthMiddleware::class);

$router->resolve();