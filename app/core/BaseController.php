<?php
namespace App\Core;

class BaseController
{
    protected function render(string $view, array $data = []): void
    {
        $viewFile = APP_ROOT . '/app/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('Không tìm thấy View: ' . $view);
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require APP_ROOT . '/app/views/layouts/main.php';
    }

    protected function redirect(string $path = ''): void
    {
        redirect($path);
    }

    protected function requireLogin(): void
    {
        if (!is_logged_in()) {
            flash('warning', 'Bạn cần đăng nhập để sử dụng chức năng này.');
            $this->redirect('auth/login');
        }
    }

    protected function requireAdmin(): void
    {
        if (!is_logged_in()) {
            flash('warning', 'Vui lòng đăng nhập bằng tài khoản quản trị.');
            $this->redirect('auth/login');
        }

        if (!is_admin()) {
            http_response_code(403);
            $this->render('errors/403', ['pageTitle' => 'Không có quyền truy cập']);
            exit;
        }
    }
}
