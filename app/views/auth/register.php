<section class="auth-section container"><div class="auth-card"><div class="auth-intro"><span class="eyebrow">BẮT ĐẦU HÀNH TRÌNH</span><h1>Tạo tài khoản</h1><p>Tham gia cộng đồng yêu du lịch và lưu lại những điểm đến thú vị.</p><div class="auth-decoration">⌖</div></div><div class="auth-form-wrap">
    <?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/register')) ?>" class="stack-form">
        <?= csrf_field() ?>
        <label>Tên hiển thị<input type="text" name="username" value="<?= e($_POST['username'] ?? '') ?>" minlength="3" maxlength="40" required autocomplete="nickname" placeholder="Tên của bạn"></label>
        <label>Email<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autocomplete="email" placeholder="name@example.com"></label>
        <label>Mật khẩu<input type="password" name="password" minlength="8" required autocomplete="new-password" placeholder="Ít nhất 8 ký tự"></label>
        <label>Nhập lại mật khẩu<input type="password" name="password_confirmation" minlength="8" required autocomplete="new-password" placeholder="Nhập lại mật khẩu"></label>
        <button class="button button-primary button-block" type="submit">Tạo tài khoản</button>
    </form><p class="auth-switch">Đã có tài khoản? <a href="<?= e(url('auth/login')) ?>">Đăng nhập</a></p>
</div></div></section>
