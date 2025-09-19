<?php
require_once __DIR__ . '/../models/User.php';

class Auth {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
        session_start();
    }

    public function login($username, $password) {
        $user = $this->userModel->authenticate($username, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        return true;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            if (!isset($_SESSION['email'])) {
                $user = $this->userModel->find($_SESSION['user_id']);
                if ($user) {
                    $_SESSION['email'] = $user['email'];
                }
            }

            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email'] ?? '',
                'role' => $_SESSION['role'],
                'first_name' => $_SESSION['first_name'],
                'last_name' => $_SESSION['last_name']
            ];
        }
        return null;
    }

    public function isAdmin() {
        return $this->isLoggedIn() && $_SESSION['role'] === 'admin';
    }

    public function isWriter() {
        return $this->isLoggedIn() && $_SESSION['role'] === 'writer';
    }

    public function requireLogin() {
        if (!$this->isLoggedIn()) {
            header('Location: login.php');
            exit();
        }
    }

    public function requireAdmin() {
        $this->requireLogin();
        if (!$this->isAdmin()) {
            header('Location: index.php');
            exit();
        }
    }

    public function requireWriter() {
        $this->requireLogin();
        if (!$this->isWriter()) {
            header('Location: index.php');
            exit();
        }
    }
}
?>