<?php
namespace App\Models;

use App\Core\Database;

class Comment
{
    public function forLocation(int $locationId): array
    {
        $statement = Database::connection()->prepare(
            'SELECT cm.*, u.username
             FROM comments cm
             INNER JOIN users u ON u.id = cm.user_id
             WHERE cm.location_id = :location_id
             ORDER BY cm.created_at DESC, cm.id DESC'
        );
        $statement->execute(['location_id' => $locationId]);
        return $statement->fetchAll();
    }

    public function create(int $userId, int $locationId, int $rating, string $content): void
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO comments (user_id, location_id, rating, content)
             VALUES (:user_id, :location_id, :rating, :content)'
        );
        $statement->execute([
            'user_id' => $userId,
            'location_id' => $locationId,
            'rating' => $rating,
            'content' => $content,
        ]);
    }
}
