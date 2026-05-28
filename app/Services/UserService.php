<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Validation\Validator;
use App\Request\RegisterUserRequest;
use App\Request\LoginRequest;
use App\Models\User;

class UserService
{
    private UserRepository $repo;
    private Validator $validator;

    public function __construct(
        UserRepository $repo,
        Validator $validator
    ) {
        $this->repo = $repo;
        $this->validator = $validator;
    }

    public function getUsers(): array
    {
        return $this->repo->getAll();
    }

    public function getUser(int $id): ?User
    {
        return $this->repo->findById($id);
    }

    public function register(array $data): array
    {
            //die('REGISTER METHOD CALLED');
        $errors = $this->validator->validate(
            $data,
            RegisterUserRequest::rules()
        );

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        $name = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');
        $confirmPassword = trim($data['confirm_password'] ?? '');

        if (!$name || !$email || !$password || !$confirmPassword) {
            return [
                'success' => false,
                'errors' => [
                    'form' => 'All fields are required'
                ]
            ];
        }

        if (strlen($name) < 3) {
            return [
                'success' => false,
                'errors' => [
                    'username' => 'Username too short'
                ]
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'errors' => [
                    'email' => 'Invalid email'
                ]
            ];
        }

        if (strlen($password) < 6) {
            return [
                'success' => false,
                'errors' => [
                    'password' => 'Password too short'
                ]
            ];
        }

        if ($password !== $confirmPassword) {
            return [
                'success' => false,
                'errors' => [
                    'confirm_password' => 'Passwords do not match'
                ]
            ];
        }

        if ($this->repo->findByEmail($email)) {
            return [
                'success' => false,
                'errors' => [
                    'email' => 'Email already exists'
                ]
            ];
        }

        $user = new User();
        $user->setName($name);
        $user->setEmail($email);
        $user->setPasswordHash(password_hash($password, PASSWORD_DEFAULT));

        $saved = $this->repo->insertUser($user);

        if (!$saved) {
            return [
                'success' => false,
                'errors' => [
                    'database' => 'Failed to register user'
                ]
            ];
        }

        return [
            'success' => true
        ];
    }

    public function login(array $data): array
    {
        $errors = $this->validator->validate(
            $data,
            LoginRequest::rules()
        );

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');

        if (!$email || !$password) {
            return [
                'success' => false,
                'errors' => [
                    'form' => 'Email and password required'
                ]
            ];
        }

        $user = $this->repo->findByEmail($email);

        if (!$user) {
            return [
                'success' => false,
                'errors' => [
                    'email' => 'User not found'
                ]
            ];
        }

        if (!password_verify($password, $user->getPasswordHash())) {
            return [
                'success' => false,
                'errors' => [
                    'password' => 'Invalid password'
                ]
            ];
        }

        return [
            'success' => true,
            'user' => $user->toArray()
        ];
    }

    public function deleteUser(int $id): array
    {
        $result = $this->repo->delete($id);

        return [
            'success' => $result,
            'message' => $result ? 'Deleted successfully' : 'Delete failed'
        ];
    }
}