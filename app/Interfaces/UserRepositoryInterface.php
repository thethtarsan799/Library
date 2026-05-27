<?php

namespace App\Interfaces;

interface UserRepositoryInterface
{
    public function create(array $data): bool;

    public function findByEmail(string $email): ?array;
}