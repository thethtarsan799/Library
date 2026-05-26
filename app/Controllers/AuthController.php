<?php

namespace App\Controllers;

use App\Services\UserService;

class AuthController extends BaseController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function showRegister(): void
    {
        $this->view('auth/register');
    }

    public function showLogin(): void
    {
        $this->view('auth/login');
    }

        /* LOGIN PAGE */
    public function loginPage(): void
    {
        $this->view('auth/login');
    }

    /* REGISTER PAGE */
    public function registerPage(): void
    {
        $this->view('register');
    }

    // public function register(): void
    // {
    //     try {
    //         $username = $_POST['username'] ?? '';
    //         $email = $_POST['email'] ?? '';
    //         $password = $_POST['password'] ?? '';

    //         $this->userService->register($username, $email, $password);

    //         header("Location: index.php?page=login");
    //         exit;

    //     } catch (\Exception $e) {
    //         echo $e->getMessage();
    //     }
    // }

    // public function login(): void
    // {
    //     try {
    //         $email = $_POST['email'] ?? '';
    //         $password = $_POST['password'] ?? '';

    //         if ($email === '' || $password === '') {
    //             throw new \Exception('Email and password are required.');
    //         }

    //         echo 'Login submitted for: ' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    //     } catch (\Exception $e) {
    //         echo $e->getMessage();
    //     }
    // }

   public function loginSubmit(): void
{
    $email = $this->post('email');
    $password = $this->post('password');

    $user = $this->userService->findByEmail($email);

    $userId = $user['user_id'] ?? $user['id'] ?? null;

    if ($user && $userId !== null && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $userId;
        $_SESSION['username'] = $user['username'] ?? '';

        header("Location: index.php?page=home");
        exit;
    }

    $this->view('auth/login');
}

        /* REGISTER */
    public function registerSubmit(): void
    {
        $data = [
            'username' => $this->post('username'),
            'email' => $this->post('email'),
            'password' => $this->post('password')
        ];

        if ($this->userService->createUser($data)) {
            $this->redirect('index.php?page=login');
            return;
        }

        $error = 'Registration failed. Please try again.';

        if (empty($data['email'])) {
            $error = 'Email is required.';
        } elseif ($this->userService->findByEmail($data['email']) !== null) {
            $error = 'This email is already registered.';
        }

        $this->view('auth/register', [
            'error' => $error,
            'old' => [
                'username' => $data['username'],
                'email' => $data['email']
            ]
        ]);
    }

    public function logout(): void
{
    session_unset();
    session_destroy();

    header("Location: index.php?page=login");
    exit;
}
}