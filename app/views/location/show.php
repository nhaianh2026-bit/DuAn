<div class="container breadcrumb"><a href="<?= e(url()) ?>">Trang chủ</a><span>/</span><a href="<?= e(url('location')) ?>">Địa điểm</a><span>/</span><span><?= e($location['name']) ?></span></div>
<section class="container detail-layout">
    <div class="detail-main">
        <div class="detail-cover"><img src="<?= e(image_source($location['image_url'])) ?>" alt="<?= e($location['name']) ?>"></div>
        <div class="detail-heading"><span class="eyebrow"><?= e($location['category_name'] ?: 'ĐIỂM ĐẾN') ?></span><h1><?= e($location['name']) ?></h1><p class="muted">⌖ <?= e($location['address']) ?></p><div class="place-meta"><span class="stars">★ <?= number_format((float) $location['average_rating'], 1) ?>/5</span><span><?= (int) $location['comment_count'] ?> đánh giá</span></div></div>
        <section class="detail-section"><h2>Giới thiệu</h2><p class="detail-description"><?= nl2br(e($location['description'])) ?></p></section>
        <section class="detail-section" id="reviews"><div class="section-heading compact"><div><h2>Đánh giá từ thành viên</h2><p><?= count($comments) ?> lượt chia sẻ</p></div></div>
            <?php if ($comments): ?>
                <div class="review-list">
                    <?php foreach ($comments as $comment): ?><article class="review-item"><div class="review-avatar"><?= e(mb_strtoupper(mb_substr($comment['username'], 0, 1))) ?></div><div class="review-content"><div class="review-top"><strong><?= e($comment['username']) ?></strong><span class="stars"><?= str_repeat('★', (int) $comment['rating']) ?><?= str_repeat('☆', 5 - (int) $comment['rating']) ?></span></div><p><?= nl2br(e($comment['content'])) ?></p><small class="muted"><?= e(format_date($comment['created_at'])) ?></small></div></article><?php endforeach; ?>
                </div>
            <?php else: ?><p class="muted">Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận!</p><?php endif; ?>
        </section>
        <section class="detail-section review-form-section"><h2>Chia sẻ đánh giá của bạn</h2>
            <?php if (is_logged_in()): ?>
                <form method="post" action="<?= e(url('comment/store')) ?>" class="stack-form">
                    <?= csrf_field() ?><input type="hidden" name="location_id" value="<?= (int) $location['id'] ?>">
                    <label>Chấm điểm<select name="rating" required><option value="5">★★★★★ – Tuyệt vời</option><option value="4">★★★★☆ – Rất tốt</option><option value="3">★★★☆☆ – Bình thường</option><option value="2">★★☆☆☆ – Chưa tốt</option><option value="1">★☆☆☆☆ – Không hài lòng</option></select></label>
                    <label>Bình luận<textarea name="content" rows="4" minlength="3" maxlength="1000" required placeholder="Chia sẻ trải nghiệm của bạn..."></textarea></label>
                    <button class="button button-primary" type="submit">Gửi đánh giá</button>
                </form>
            <?php else: ?><div class="login-prompt">Bạn cần <a href="<?= e(url('auth/login')) ?>">đăng nhập</a> để gửi bình luận và đánh giá.</div><?php endif; ?>
        </section>
    </div>
    <aside class="detail-sidebar"><div class="side-card"><h3>Lưu địa điểm này</h3><p class="muted">Giữ lại những nơi bạn muốn ghé thăm.</p>
        <?php if (is_logged_in()): ?><form method="post" action="<?= e(url('favorite/toggle/' . $location['id'])) ?>"><?= csrf_field() ?><button class="button <?= $isFavorite ? 'button-danger' : 'button-outline' ?> button-block" type="submit"><?= $isFavorite ? '♥ Đã lưu yêu thích' : '♡ Thêm vào yêu thích' ?></button></form>
        <?php else: ?><a class="button button-outline button-block" href="<?= e(url('auth/login')) ?>">Đăng nhập để lưu</a><?php endif; ?>
    </div><div class="side-note"><span>✦</span><strong>Mẹo nhỏ</strong><p>Hãy đọc đánh giá và tìm hiểu thông tin mới nhất trước khi lên lịch tham quan.</p></div></aside>
</section>
