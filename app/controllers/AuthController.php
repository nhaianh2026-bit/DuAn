<?php
namespace App\Controllers;

use App\Core\BaseController;
use App\Models\User;

class AuthController extends BaseController
{
    public function register(): void
    {
        if (is_logged_in()) $this->redirect();

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $username = trim((string) ($_POST['username'] ?? ''));
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $confirm = (string) ($_POST['password_confirmation'] ?? '');

            if (mb_strlen($username) < 3 || mb_strlen($username) > 40) {
                $errors[] = 'Tên hiển thị cần có từ 3 đến 40 ký tự.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Email chưa đúng định dạng.';
            }
            if (trim($password) === '' || mb_strlen($password) < 8 || strlen($password) > 72) {
                $errors[] = 'Mật khẩu cần có từ 8 đến 72 ký tự và không chỉ chứa khoảng trắng.';
            }
            if ($password !== $confirm) {
                $errors[] = 'Mật khẩu xác nhận chưa khớp.';
            }

            $userModel = new User();
            if (!$errors && $userModel->findByEmail($email)) {
                $errors[] = 'Email này đã được sử dụng.';
            }

            if (!$errors) {
                try {
                    $userModel->create($username, $email, $password);
                    $user = $userModel->findByEmail($email);
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id' => (int) $user['id'],
                        'username' => $user['username'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                    ];
                    flash('success', 'Tạo tài khoản thành công. Chào mừng bạn đến với Mini Travel Hub!');
                    $this->redirect();
                } catch (\PDOException $exception) {
                    error_log('Register error: ' . $exception->getMessage());
                    if ((string) $exception->getCode() === '23000') {
                        $errors[] = 'Tên hiển thị hoặc email này đã được sử dụng.';
                    } else {
                        $errors[] = 'Không thể tạo tài khoản. Hãy kiểm tra lại thông tin.';
                    }
                }
            }
        }

        $this->render('auth/register', ['pageTitle' => 'Đăng ký', 'errors' => $errors]);
    }

    public function login(): void
    {
        if (is_logged_in()) $this->redirect();

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
            $password = (string) ($_POST['password'] ?? '');
            $user = $email !== '' ? (new User())->findByEmail($email) : null;

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Email hoặc mật khẩu chưa chính xác.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => (int) $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                flash('success', 'Đăng nhập thành công.');
                $this->redirect();
            }
        }

        $this->render('auth/login', ['pageTitle' => 'Đăng nhập', 'errors' => $errors]);
    }

    public function logout(): void
    {
        verify_csrf();
        unset($_SESSION['user']);
        session_regenerate_id(true);
        flash('success', 'Bạn đã đăng xuất.');
        $this->redirect();
    }
}
