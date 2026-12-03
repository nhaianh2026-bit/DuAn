<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Comment;
use App\Models\Location;

class CommentController extends BaseController
{
    public function store(): void
    {
        $this->requireLogin();
        verify_csrf();

        $locationId = (int) ($_POST['location_id'] ?? 0);
        $rating = (int) ($_POST['rating'] ?? 0);
        $content = trim((string) ($_POST['content'] ?? ''));
        $location = (new Location())->find($locationId);

        if (!$location) {
            flash('danger', 'Địa điểm không tồn tại.');
            $this->redirect('location');
        }
        if ($rating < 1 || $rating > 5 || mb_strlen($content) < 3 || mb_strlen($content) > 1000) {
            flash('danger', 'Vui lòng chọn số sao từ 1–5 và nhập bình luận từ 3 đến 1.000 ký tự.');
            $this->redirect('location/show/' . $locationId);
        }

        try {
            (new Comment())->create((int) current_user()['id'], $locationId, $rating, $content);
            flash('success', 'Cảm ơn bạn đã gửi đánh giá!');
        } catch (\PDOException $exception) {
            error_log('Comment store error: ' . $exception->getMessage());
            flash('danger', 'Không thể gửi đánh giá lúc này. Hãy thử đăng nhập lại.');
        }
        $this->redirect('location/show/' . $locationId);
    }
}
