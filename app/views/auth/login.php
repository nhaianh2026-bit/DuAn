<section class="auth-section container"><div class="auth-card"><div class="auth-intro"><span class="eyebrow">CHÀO MỪNG TRỞ LẠI</span><h1>Đăng nhập</h1><p>Đăng nhập để lưu địa điểm yêu thích và chia sẻ trải nghiệm của bạn.</p><div class="auth-decoration">✦</div></div><div class="auth-form-wrap">
    <?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/login')) ?>" class="stack-form">
        <?= csrf_field() ?>
        <label>Email<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required autocomplete="email" placeholder="name@example.com"></label>
        <label>Mật khẩu<input type="password" name="password" required autocomplete="current-password" placeholder="Nhập mật khẩu"></label>
        <button class="button button-primary button-block" type="submit">Đăng nhập</button>
    </form><p class="auth-switch">Chưa có tài khoản? <a href="<?= e(url('auth/register')) ?>">Đăng ký ngay</a></p>
</div></div></section>
