<?php
namespace App\Models;

use App\Core\Database;

class Location
{
    /**
     * Câu SELECT dùng chung kèm tên danh mục và thống kê đánh giá.
     */
    private function baseSelectSql(): string
    {
        return "SELECT l.*, c.name AS category_name,
                       COALESCE(review_stats.average_rating, 0) AS average_rating,
                       COALESCE(review_stats.comment_count, 0) AS comment_count
                FROM locations l
                LEFT JOIN categories c ON c.id = l.category_id
                LEFT JOIN (
                    SELECT location_id, AVG(rating) AS average_rating, COUNT(*) AS comment_count
                    FROM comments GROUP BY location_id
                ) AS review_stats ON review_stats.location_id = l.id";
    }

    public function all(string $keyword = '', int $categoryId = 0, ?int $limit = null): array
    {
        $sql = $this->baseSelectSql() . ' WHERE 1 = 1';
        $params = [];

        if ($keyword !== '') {
            $like = '%' . $keyword . '%';
            $sql .= ' AND (l.name LIKE :kw_name OR l.address LIKE :kw_address OR l.description LIKE :kw_desc)';
            $params['kw_name'] = $like;
            $params['kw_address'] = $like;
            $params['kw_desc'] = $like;
        }
        if ($categoryId > 0) {
            $sql .= ' AND l.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }

        $sql .= ' ORDER BY l.id DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . max(1, (int) $limit);
        }

        $statement = Database::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = $this->baseSelectSql() . ' WHERE l.id = :id';
        $statement = Database::connection()->prepare($sql);
        $statement->execute(['id' => $id]);
        $location = $statement->fetch();
        return $location ?: null;
    }

    public function create(array $data): int
    {
        $statement = Database::connection()->prepare(
            'INSERT INTO locations (category_id, name, description, address, image_url)
             VALUES (:category_id, :name, :description, :address, :image_url)'
        );
        $statement->execute([
            'category_id' => $data['category_id'] ?: null,
            'name' => $data['name'],
            'description' => $data['description'],
            'address' => $data['address'],
            'image_url' => $data['image_url'] ?: null,
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $statement = Database::connection()->prepare(
            'UPDATE locations
             SET category_id = :category_id, name = :name, description = :description,
                 address = :address, image_url = :image_url
             WHERE id = :id'
        );
        return $statement->execute([
            'category_id' => $data['category_id'] ?: null,
            'name' => $data['name'],
            'description' => $data['description'],
            'address' => $data['address'],
            'image_url' => $data['image_url'] ?: null,
            'id' => $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $statement = Database::connection()->prepare('DELETE FROM locations WHERE id = :id');
        return $statement->execute(['id' => $id]);
    }
}
