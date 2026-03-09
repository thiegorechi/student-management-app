<?php

class AuthController {

    private $userModel;

    public function __construct($db) {
        $this->userModel = new User($db);
    }

    public function register() {
        include __DIR__ . '/../views/auth/register.php';
    }

    public function storeRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            if ($this->userModel->findByEmail($email)) {
                $_SESSION['error'] = 'Email already exists.';
                header('Location: index.php?action=register');
                exit;
            }

            $this->userModel->create($username, $email, $password);

            $_SESSION['success'] = 'Registration successful. Please login.';
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function login() {
        include __DIR__ . '/../views/auth/login.php';
    }

    public function storeLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email']);
            $password = trim($_POST['password']);

            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                header('Location: index.php?action=students');
                exit;
            }

            $_SESSION['error'] = 'Invalid email or password.';
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}