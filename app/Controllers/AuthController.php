<?php

namespace App\Controllers;

use App\Services\UserService;
use App\Request\RegisterUserRequest;
use App\Request\LoginRequest;
use App\Validation\Validator;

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
        // $this->view('auth/register');
    }

public function loginSubmit(): void
{
    $data = [
        'email' => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? ''
    ];

    $result = $this->userService->login($data);

    // ❌ Login fail
    if (!$result['success']) {

        $this->view('auth/login', [
            'error' => $result['errors'],
            'old' => $data
        ]);

        return;
    }

    // ✅ Login success
    $_SESSION['user_id'] = $result['user']['user_id'] ?? $result['user']['id'];
$_SESSION['username'] = $result['user']['name'] ?? '';
    // ✅ Redirect
    header('Location: index.php?page=home');
    exit;
}

public function registerSubmit(): void
{
        //die("CONTROLLER HIT");
    //die('<pre>' . print_r($_POST, true) . '</pre>');

    $data = [
        'username' => $this->post('username'),
        'email' => $this->post('email'),
        'password' => $this->post('password'),
        'confirm_password' => $this->post('confirm_password')
    ];

    $result = $this->userService->register($data);


    if (!$result['success']) {

        $this->view('auth/register', [
            'error' => $result['errors'],
            'old' => $data
        ]);

        return;
    }

    // SUCCESS
    header("Location: index.php?page=login");
    exit;
}

    public function register(): void
{
    $errors = [];

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Validation
    if ($username === '') {
        $errors['username'] = 'Username is required';
    }

    if ($email === '') {
        $errors['email'] = 'Email is required';
    }

    if ($password === '') {
        $errors['password'] = 'Password is required';
    }

    // If errors exist
    if (!empty($errors)) {
        $this->view('auth/register', [
            'errors' => $errors,
            'old' => $_POST
        ]);
        return;
    }

    // Save user here
    echo "Register Success";
}

    public function logout(): void
{
    session_unset();
    session_destroy();

    header("Location: index.php?page=login");
    exit;
}
}