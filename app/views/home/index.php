<section class="hero">
    <div class="container hero-content">
        <span class="eyebrow">VẺ ĐẸP CỐ ĐÔ HOA LƯ</span>
        <h1>Chạm vào vẻ đẹp<br><em>Ninh Bình</em></h1>
        <p>Khám phá danh thắng, văn hóa và những điểm đến đáng nhớ của quê hương Ninh Bình.</p>
        <a class="button button-light" href="<?= e(url('location')) ?>">Khám phá địa điểm <span>→</span></a>
    </div>
    <div class="hero-badge"><span>✦</span><small>DISCOVER</small><b>NINH BÌNH</b></div>
</section>
<section class="section container">
    <div class="section-heading">
        <div><span class="eyebrow">GỢI Ý CHO BẠN</span><h2>Địa điểm nổi bật</h2><p>Những điểm đến bạn có thể bắt đầu hành trình khám phá.</p></div>
        <a class="text-link" href="<?= e(url('location')) ?>">Xem tất cả <span>→</span></a>
    </div>
    <div class="card-grid">
        <?php foreach ($locations as $location): ?>
            <article class="place-card">
                <a class="place-image" href="<?= e(url('location/show/' . $location['id'])) ?>">
                    <img src="<?= e(image_source($location['image_url'])) ?>" alt="<?= e($location['name']) ?>" loading="lazy">
                    <span class="image-tag"><?= e($location['category_name'] ?: 'Điểm đến') ?></span>
                </a>
                <div class="place-body">
                    <h3><a href="<?= e(url('location/show/' . $location['id'])) ?>"><?= e($location['name']) ?></a></h3>
                    <p class="muted location-address">⌖ <?= e($location['address']) ?></p>
                    <div class="place-meta"><span class="stars">★ <?= number_format((float) $location['average_rating'], 1) ?></span><span><?= (int) $location['comment_count'] ?> đánh giá</span></div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$locations): ?><div class="empty-state">Chưa có địa điểm. Hãy thêm dữ liệu trong cơ sở dữ liệu để bắt đầu.</div><?php endif; ?>
</section>
<section class="callout-section"><div class="container callout"><div><span class="eyebrow">LÊN KẾ HOẠCH CỦA BẠN</span><h2>Mỗi hành trình bắt đầu từ một điểm đến.</h2><p>Tìm kiếm địa điểm phù hợp và lưu lại những nơi bạn yêu thích.</p></div><a class="button button-primary" href="<?= e(url('location')) ?>">Tìm địa điểm ngay →</a></div></section>
