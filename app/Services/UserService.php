<?php

namespace App\Services;

use App\Repositories\UserRepository;
use App\Validators\UserValidator;

class UserService
{
    private UserRepository $repo;
    private UserValidator $validator;

        public function register(array $data): array
    {
        $errors = $this->validator->validateRegister($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // business logic (not controller)
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        $this->repo->create($data);

        return [
            'success' => true
        ];
    }

    public function login(array $data): array
    {
        $errors = $this->validator->validateLogin($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        $user = $this->repo->findByEmail($data['email']);

    if (!$user) {
        return [
            'success' => false,
            'errors' => ['email' => 'User not found']
        ];
    }

    // 3. verify password
    if (!password_verify($data['password'], $user['password'])) {
        return [
            'success' => false,
            'errors' => ['password' => 'Incorrect password']
        ];
    }

    return [
        'success' => true,
        'user' => $user
    ];
}

    public function __construct(UserRepository $repo, UserValidator $validator)
    {
        $this->repo = $repo;
           $this->validator = $validator;
    }

    public function getUsers(): array
    {
        return $this->repo->getAll();
    }

    public function getUser(int $id): ?array
    {
        return $this->repo->getById($id);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->repo->findByEmail($email);
    }

    public function createUser(array $data): bool
    {
        if (empty($data['email']) || $this->findByEmail($data['email']) !== null) {
            return false;
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);

        return $this->repo->create($data);
    }

    public function updateUser(int $id, array $data): bool
    {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        }

        return $this->repo->update($id, $data);
    }

    public function deleteUser(int $id): bool
    {
        return $this->repo->delete($id);
    }
}