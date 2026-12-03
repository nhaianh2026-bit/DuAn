<?php
namespace App\Models;

use App\Core\Database;

class Favorite
{
    public function has(int $userId, int $locationId): bool
    {
        $statement = Database::connection()->prepare(
            'SELECT user_id FROM favorite_locations WHERE user_id = :user_id AND location_id = :location_id'
        );
        $statement->execute(['user_id' => $userId, 'location_id' => $locationId]);
        return (bool) $statement->fetch();
    }

    public function toggle(int $userId, int $locationId): bool
    {
        if ($this->has($userId, $locationId)) {
            $statement = Database::connection()->prepare(
                'DELETE FROM favorite_locations WHERE user_id = :user_id AND location_id = :location_id'
            );
            $statement->execute(['user_id' => $userId, 'location_id' => $locationId]);
            return false;
        }

        $statement = Database::connection()->prepare(
            'INSERT INTO favorite_locations (user_id, location_id) VALUES (:user_id, :location_id)'
        );
        $statement->execute(['user_id' => $userId, 'location_id' => $locationId]);
        return true;
    }

    public function forUser(int $userId): array
    {
        $statement = Database::connection()->prepare(
            "SELECT l.*, c.name AS category_name,
                    COALESCE(review_stats.average_rating, 0) AS average_rating,
                    COALESCE(review_stats.comment_count, 0) AS comment_count
             FROM favorite_locations f
             INNER JOIN locations l ON l.id = f.location_id
             LEFT JOIN categories c ON c.id = l.category_id
             LEFT JOIN (
                 SELECT location_id, AVG(rating) AS average_rating, COUNT(*) AS comment_count
                 FROM comments GROUP BY location_id
             ) AS review_stats ON review_stats.location_id = l.id
             WHERE f.user_id = :user_id
             ORDER BY l.name ASC"
        );
        $statement->execute(['user_id' => $userId]);
        return $statement->fetchAll();
    }
}
