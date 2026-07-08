<?php

require_once __DIR__ . '/../core/Session.php';

class AuthController
{
    public function loginForm()
    {
        require __DIR__ . '/../views/login.view.php';
    }

    public function login()
    {
        $user = $_POST['user'];
        $pass = $_POST['pass'];

        // LOGIN FALSO (demo)
        if ($user === 'admin' && $pass === '1234') {

            $_SESSION['user'] = $user;

            header('Location: ' . BASE_URL . '/');
            exit;
        }

        echo "Login fallito";
    }

    public function logout()
    {
        unset($_SESSION['user']);
  header("Location: " . BASE_URL . "/");
exit;
    }
}