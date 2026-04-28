<?php
require_once BASE_PATH . '/app/models/Usuario.php';

class AuthController {

    public function loginVista() {
        require BASE_PATH . '/app/views/auth/login.php';
    }

    public function login() {
        session_start();

        $user = Usuario::login($_POST['usuario'], $_POST['password']);

        if ($user) {
            $_SESSION['usuario'] = $user;

            header("Location: index.php");
        } else {
            header("Location: index.php?modulo=auth&error=1");
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?modulo=auth");
    }
}