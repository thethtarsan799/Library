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
//     public function loginSubmit(): void
// {
//     $data = [
//         'email'    => $_POST['email'] ?? '',
//         'password' => $_POST['password'] ?? ''
//     ];

//     $result = $this->userService->login($data);

//     // login fail
//     if (!$result['success']) {

//         $this->view('auth/login', [
//             'error' => $result['errors'],
//             'old'   => $data
//         ]);

//         return;
//     }

//     // login success → session save
//     $_SESSION['user_id'] = $result['user']['id'];
//     $_SESSION['username'] = $result['user']['username'];

//     // redirect home
//     header("Location: index.php?page=home");
//     exit;
// }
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
    $_SESSION['username'] = $result['user']['username'] ?? '';

    // ✅ Redirect
    header('Location: index.php?page=home');
    exit;
}
//    public function loginSubmit(): void
// {
//     $email = $this->post('email');
//     $password = $this->post('password');

//     $user = $this->userService->findByEmail($email);

//     $userId = $user['user_id'] ?? $user['id'] ?? null;

//     if ($user && $userId !== null && password_verify($password, $user['password'])) {
//         $_SESSION['user_id'] = $userId;
//         $_SESSION['username'] = $user['username'] ?? '';

//         header("Location: index.php?page=home");
//         exit;
//     }

//     $this->view('auth/login');
// }

//     public function loginSubmit(): void
// {
//     $data = [
//         'email'    => $this->post('email'),
//         'password' => $this->post('password')
//     ];

//       // ✅ VALIDATION 
//     $validator = new Validator();

//     $errors = $validator->validate(
//         $data,
//         LoginRequest::rules()
//     );

//     $error = [];

// $email = trim($_POST['email'] ?? '');
// $password = trim($_POST['password'] ?? '');

// if ($email === '') {
//     $error['email'] = 'Email is required';
// }

// if ($password === '') {
//     $error['password'] = 'Password is required';
// }

//     // ❌ error ရှိရင် login page ပြန်ပြ
//     if (!empty($errors)) {
//         $this->view('auth/login', [
//             'error' => $errors,
//             'old' => $data
//         ]);
//         return;
//     }

//     $result = $this->userService->login($data);

//     if (!$result['success']) {
//         $this->view('auth/login', [
//             'error' => $result['errors'],
//             'old' => $data
//         ]);
//         return;
//     }

//     $_SESSION['user_id'] = $result['user']['user_id'] ?? $result['user']['id'];
//     $_SESSION['username'] = $result['user']['username'];

//     $this->redirect('index.php?page=home');
// }

//         public function loginSubmit(): void
//     {
//         if (session_status() === PHP_SESSION_NONE) {
//             session_start();
//         }

//         $email = $_POST['email'] ?? '';
//         $password = $_POST['password'] ?? '';

//         $user = $this->userService->findByEmail($email);

//     if (!$user || !password_verify($password, $user['password'])) {
//         $error['email'] = "Invalid email or password";
//         $this->view('auth/login', [
//             'error' => $error,
//             'old' => $_POST
//         ]);
//         return;
//     }

//     // ✅ SUCCESS LOGIN
//     $_SESSION['user_id'] = $user['user_id'];
//     $_SESSION['username'] = $user['username'];

//     // IMPORTANT: redirect
//     header("Location: index.php?page=home");
//     exit;
// }
//         /* REGISTER */
    public function registerSubmit(): void
    {
//         use App\Request\RegisterUserRequest;
// use App\Validation\Validator;

// $validator = new Validator();

// $errors = $validator->validate($_POST, RegisterUserRequest::rules());

// if (!empty($errors)) {
//     // return errors to view
// }
        $data = [
            'username' => $this->post('username'),
            'email' => $this->post('email'),
            'password' => $this->post('password')
        ];

         $validator = new Validator();

    $errors = $validator->validate(
        $data,
        RegisterUserRequest::rules()
    );

     // ❌ error ရှိရင် form ပြန်ပြ
    if (!empty($errors)) {
        $this->view('auth/register', [
            'error' => $errors,
            'old' => $data
        ]);
        return;
    }

        // 👉 CALL SERVICE (validation happens inside service)
    $result = $this->userService->register($data);

    // ❌ validation failed
    if (!$result['success']) {
        $this->view('auth/register', [
            'error' => $result['errors'],
            'old' => $data
        ]);
        return;
    }

   
    // ✅ success
    $this->redirect('index.php?page=login');



        // if ($this->userService->createUser($data)) {
        //     $this->redirect('index.php?page=login');
        //     return;
        // }

        // $error = 'Registration failed. Please try again.';

        // if (empty($data['email'])) {
        //     $error = 'Email is required.';
        // } elseif ($this->userService->findByEmail($data['email']) !== null) {
        //     $error = 'This email is already registered.';
        // }

        // $this->view('auth/register', [
        //     'error' => $error,
        //     'old' => [
        //         'username' => $data['username'],
        //         'email' => $data['email']
        //     ]
        // ]);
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