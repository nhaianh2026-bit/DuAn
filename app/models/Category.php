<?php
namespace App\Models;

use App\Core\Database;

class Category
{
    public function all(): array
    {
        $statement = Database::connection()->query('SELECT * FROM categories ORDER BY name ASC');
        return $statement->fetchAll();
    }

    public function exists(int $id): bool
    {
        $statement = Database::connection()->prepare('SELECT id FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
        return (bool) $statement->fetch();
    }
}
