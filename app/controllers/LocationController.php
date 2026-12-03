<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Favorite;
use App\Models\Location;

class LocationController extends BaseController
{
    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $categoryId = max(0, (int) ($_GET['category'] ?? 0));
        $this->render('location/index', [
            'pageTitle' => 'Địa điểm du lịch',
            'locations' => (new Location())->all($keyword, $categoryId),
            'categories' => (new Category())->all(),
            'keyword' => $keyword,
            'selectedCategory' => $categoryId,
        ]);
    }

    public function show(int $id): void
    {
        $locationModel = new Location();
        $location = $locationModel->find($id);
        if (!$location) {
            http_response_code(404);
            $this->render('errors/404', ['pageTitle' => 'Không tìm thấy địa điểm']);
            return;
        }

        $user = current_user();
        $isFavorite = $user ? (new Favorite())->has((int) $user['id'], $id) : false;
        $this->render('location/show', [
            'pageTitle' => $location['name'],
            'location' => $location,
            'comments' => (new Comment())->forLocation($id),
            'isFavorite' => $isFavorite,
        ]);
    }
}
