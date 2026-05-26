<?php

namespace App\Services;

use App\Repositories\UserRepository;

class UserService
{
    private UserRepository $repo;

    public function __construct(UserRepository $repo)
    {
        $this->repo = $repo;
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