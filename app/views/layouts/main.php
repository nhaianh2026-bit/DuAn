<?php $flashMessage = take_flash(); ?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <meta name="description" content="Mini Travel Hub – khám phá các địa điểm du lịch Ninh Bình.">
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url()) ?>"><span class="brand-mark">✦</span><span>MINI <b>TRAVEL HUB</b><small>Khám phá Ninh Bình</small></span></a>
        <button class="menu-toggle" type="button" aria-label="Mở menu" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a href="<?= e(url()) ?>">Trang chủ</a>
            <a href="<?= e(url('location')) ?>">Địa điểm</a>
            <?php if (is_logged_in()): ?>
                <a href="<?= e(url('favorite')) ?>">Yêu thích</a>
                <?php if (is_admin()): ?><a href="<?= e(url('admin/location')) ?>">Quản trị</a><?php endif; ?>
                <span class="nav-user">Xin chào, <?= e(current_user()['username']) ?></span>
                <form class="inline-form" method="post" action="<?= e(url('auth/logout')) ?>">
                    <?= csrf_field() ?>
                    <button class="nav-button" type="submit">Đăng xuất</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('auth/login')) ?>">Đăng nhập</a>
                <a class="nav-cta" href="<?= e(url('auth/register')) ?>">Đăng ký</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
    <div class="container flash-container">
        <?php if ($flashMessage): ?>
            <div class="alert alert-<?= e($flashMessage['type']) ?>" role="status"><?= e($flashMessage['message']) ?></div>
        <?php endif; ?>
    </div>
    <?= $content ?>
</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div><strong>MINI TRAVEL HUB</strong><p>Website học tập giới thiệu địa điểm du lịch Ninh Bình.</p></div>
        <div class="footer-note">Sản phẩm dự án học sinh THCS · 2026</div>
    </div>
</footer>
<script src="<?= e(url('assets/js/app.js')) ?>"></script>
</body>
</html>
