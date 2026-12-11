<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Support\Flash;
use App\Support\Security;
use App\Validators\FormValidator;
use PDO;

class AuthController
{
    private UserModel $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new UserModel($pdo);
    }

    public function showLogin(): void
    {
        $pageTitle = 'Login | BabySit System';
        require __DIR__ . '/../../includes/header.php';
        require __DIR__ . '/../../pages/login.php';
        require __DIR__ . '/../../includes/footer.php';
        Flash::clearOld();
    }

    public function login(): void
    {
        if (!Security::checkCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF token invalid.');
        }

        $email = trim($_POST['email'] ?? '');
        $pass  = (string)($_POST['password'] ?? '');
        Flash::setOld(['email' => $email]);

        $user = $this->users->findByEmail($email);
        if (!$user || !password_verify($pass, $user['password_hash'])) {
            Flash::set('error', 'Wrong email or password.');
            header('Location: index.php?route=login');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user_id']  = (int)$user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        Flash::clearOld();

        $target = $user['role'] === 'sitter' ? 'index.php?route=dashboard' : 'index.php?route=bookings';
        header('Location: ' . $target);
        exit;
    }

    public function showRegister(): void
    {
        $pageTitle = 'Register | BabySit System';
        require __DIR__ . '/../../includes/header.php';
        require __DIR__ . '/../../pages/register.php';
        require __DIR__ . '/../../includes/footer.php';
        Flash::clearOld();
    }

    public function register(): void
    {
        if (!Security::checkCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('CSRF token invalid.');
        }

        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $pass     = (string)($_POST['password'] ?? '');
        $role     = $_POST['role'] ?? 'parent';
        Flash::setOld(['username' => $username, 'email' => $email, 'role' => $role]);

        $errors = FormValidator::register($_POST);
        if ($this->users->existsByEmailOrUsername($email, $username)) {
            $errors[] = 'Email or username already exists.';
        }

        if (!empty($errors)) {
            Flash::set('error', implode(' ', $errors));
            header('Location: index.php?route=register');
            exit;
        }

        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $this->users->create($username, $email, $hash, $role);
        Flash::clearOld();
        Flash::set('success', 'Registration successful. Please log in.');
        header('Location: index.php?route=login');
        exit;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
        header('Location: index.php?route=login');
        exit;
    }
}