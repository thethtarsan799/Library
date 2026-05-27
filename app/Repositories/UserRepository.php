<?php

namespace App\Repositories;

use App\Interfaces\UserRepositoryInterface;
use PDO;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected string $table = 'users';
    protected string $primaryKey = 'user_id';

    public function __construct(PDO $db)
    {
        parent::__construct($db);
    }

    

    public function getById(int $id): ?array
    {
        $result = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id"
        );

        $result->bindParam(':id', $id, PDO::PARAM_INT);
        $result->execute();

        $user = $result->fetch(PDO::FETCH_ASSOC);
        $result->closeCursor();

        return $user === false ? null : $user;
    }

    public function create(array $data): bool
    {
        $columns = array_keys($data);
        $placeholders = array_map(fn($column) => ":{$column}", $columns);

        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $statement = $this->db->prepare($sql);

        foreach ($data as $column => $value) {
            $statement->bindValue(":{$column}", $value);
        }

        return $statement->execute();
    }


    public function update(int $id, array $data): bool
{
    // OPTIONAL: allow only real DB columns (IMPORTANT FIX)
    $allowedColumns = ['username', 'email']; // 🔥 change based on your DB

    $data = array_intersect_key($data, array_flip($allowedColumns));

    $columns = array_keys($data);

    if (empty($columns)) {
        return false;
    }

    $assignments = array_map(fn($column) => "{$column} = :{$column}", $columns);

    $sql = sprintf(
        "UPDATE %s SET %s WHERE %s = :id",
        $this->table,
        implode(', ', $assignments),
        $this->primaryKey
    );

    $statement = $this->db->prepare($sql);

    foreach ($data as $column => $value) {
        $statement->bindValue(":{$column}", $value);
    }

    $statement->bindValue(':id', $id, PDO::PARAM_INT);

    return $statement->execute();
}

    // public function update(int $id, array $data): bool
    // {
    //     $columns = array_keys($data);
    //     $assignments = array_map(fn($column) => "{$column} = :{$column}", $columns);

    //     $sql = sprintf(
    //         "UPDATE %s SET %s WHERE %s = :id",
    //         $this->table,
    //         implode(', ', $assignments),
    //         $this->primaryKey
    //     );

    //     $statement = $this->db->prepare($sql);

    //     foreach ($data as $column => $value) {
    //         $statement->bindValue(":{$column}", $value);
    //     }

    //     $statement->bindValue(':id', $id, PDO::PARAM_INT);

    //     return $statement->execute();
    // }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id"
        );

        $statement->bindParam(':id', $id, PDO::PARAM_INT);

        return $statement->execute();
    }

    public function findByEmail(string $email): ?array
    {
        $result = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE email = :email"
        );

        $result->bindParam(':email', $email, PDO::PARAM_STR);
        $result->execute();

        $user = $result->fetch(PDO::FETCH_ASSOC);
        $result->closeCursor();

        return $user === false ? null : $user;
    }
}