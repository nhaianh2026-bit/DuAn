<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Category;
use App\Models\Location;

class AdminController extends BaseController
{
    public function index(): void
    {
        $this->requireAdmin();
        $this->render('admin/index', [
            'pageTitle' => 'Quản trị địa điểm',
            'locations' => (new Location())->all(),
        ]);
    }

    public function create(): void
    {
        $this->requireAdmin();
        $this->render('admin/create', [
            'pageTitle' => 'Thêm địa điểm',
            'categories' => (new Category())->all(),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(): void
    {
        $this->requireAdmin();
        verify_csrf();
        $data = $this->readLocationForm();
        $errors = $this->validateLocation($data);

        if ($errors) {
            $this->render('admin/create', [
                'pageTitle' => 'Thêm địa điểm', 'categories' => (new Category())->all(),
                'errors' => $errors, 'old' => $data,
            ]);
            return;
        }

        try {
            (new Location())->create($data);
            flash('success', 'Đã thêm địa điểm mới.');
            $this->redirect('admin/location');
        } catch (\PDOException $exception) {
            error_log('Admin store location error: ' . $exception->getMessage());
            $this->render('admin/create', [
                'pageTitle' => 'Thêm địa điểm',
                'categories' => (new Category())->all(),
                'errors' => ['Không thể lưu địa điểm. Hãy kiểm tra lại danh mục và cấu trúc cơ sở dữ liệu.'],
                'old' => $data,
            ]);
        }
    }

    public function edit(int $id): void
    {
        $this->requireAdmin();
        $location = (new Location())->find($id);
        if (!$location) {
            flash('danger', 'Không tìm thấy địa điểm cần sửa.');
            $this->redirect('admin/location');
        }
        $this->render('admin/edit', [
            'pageTitle' => 'Sửa địa điểm', 'categories' => (new Category())->all(),
            'location' => $location, 'errors' => [], 'old' => $location,
        ]);
    }

    public function update(int $id): void
    {
        $this->requireAdmin();
        verify_csrf();
        $locationModel = new Location();
        $location = $locationModel->find($id);
        if (!$location) {
            flash('danger', 'Không tìm thấy địa điểm cần sửa.');
            $this->redirect('admin/location');
        }
        $data = $this->readLocationForm();
        $errors = $this->validateLocation($data);
        if ($errors) {
            $this->render('admin/edit', [
                'pageTitle' => 'Sửa địa điểm', 'categories' => (new Category())->all(),
                'location' => $location, 'errors' => $errors, 'old' => $data,
            ]);
            return;
        }

        try {
            $locationModel->update($id, $data);
            flash('success', 'Đã cập nhật địa điểm.');
            $this->redirect('admin/location');
        } catch (\PDOException $exception) {
            error_log('Admin update location error: ' . $exception->getMessage());
            $this->render('admin/edit', [
                'pageTitle' => 'Sửa địa điểm',
                'categories' => (new Category())->all(),
                'location' => $location,
                'errors' => ['Không thể cập nhật địa điểm. Hãy kiểm tra lại danh mục và cấu trúc cơ sở dữ liệu.'],
                'old' => $data,
            ]);
        }
    }

    public function delete(int $id): void
    {
        $this->requireAdmin();
        verify_csrf();
        $locationModel = new Location();
        if (!$locationModel->find($id)) {
            flash('danger', 'Không tìm thấy địa điểm cần xóa.');
            $this->redirect('admin/location');
        }

        try {
            $locationModel->delete($id);
            flash('success', 'Đã xóa địa điểm.');
        } catch (\PDOException $exception) {
            error_log('Admin delete location error: ' . $exception->getMessage());
            flash('danger', 'Không thể xóa địa điểm vì vẫn còn dữ liệu liên quan trong cơ sở dữ liệu.');
        }
        $this->redirect('admin/location');
    }

    private function readLocationForm(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'address' => trim((string) ($_POST['address'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'image_url' => trim((string) ($_POST['image_url'] ?? '')),
        ];
    }

    private function validateLocation(array $data): array
    {
        $errors = [];
        if (mb_strlen($data['name']) < 2 || mb_strlen($data['name']) > 150) {
            $errors[] = 'Tên địa điểm cần có từ 2 đến 150 ký tự.';
        }
        if ($data['category_id'] < 0 || ($data['category_id'] > 0 && !(new Category())->exists($data['category_id']))) {
            $errors[] = 'Danh mục được chọn không hợp lệ.';
        }
        if ($data['address'] === '' || mb_strlen($data['address']) > 255) {
            $errors[] = 'Vui lòng nhập địa chỉ (tối đa 255 ký tự).';
        }
        if (mb_strlen($data['description']) < 10) {
            $errors[] = 'Phần giới thiệu cần có ít nhất 10 ký tự.';
        }
        if ($data['image_url'] !== '') {
            $scheme = strtolower((string) parse_url($data['image_url'], PHP_URL_SCHEME));
            if (!filter_var($data['image_url'], FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                $errors[] = 'Đường dẫn ảnh phải là URL bắt đầu bằng http:// hoặc https://.';
            }
        }
        return $errors;
    }
}
