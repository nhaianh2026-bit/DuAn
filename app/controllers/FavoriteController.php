<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Favorite;
use App\Models\Location;

class FavoriteController extends BaseController
{
    public function index(): void
    {
        $this->requireLogin();
        $locations = (new Favorite())->forUser((int) current_user()['id']);
        $this->render('favorite/index', [
            'pageTitle' => 'Địa điểm yêu thích',
            'locations' => $locations,
        ]);
    }

    public function toggle(int $id): void
    {
        $this->requireLogin();
        verify_csrf();
        if (!(new Location())->find($id)) {
            flash('danger', 'Địa điểm không tồn tại.');
            $this->redirect('location');
        }

        try {
            $saved = (new Favorite())->toggle((int) current_user()['id'], $id);
            flash('success', $saved ? 'Đã thêm vào danh sách yêu thích.' : 'Đã bỏ khỏi danh sách yêu thích.');
        } catch (\PDOException $exception) {
            error_log('Favorite toggle error: ' . $exception->getMessage());
            flash('danger', 'Không thể cập nhật danh sách yêu thích lúc này.');
        }

        if (($_POST['redirect_to'] ?? '') === 'favorite') {
            $this->redirect('favorite');
        }
        $this->redirect('location/show/' . $id);
    }
}
