<section class="page-banner"><div class="container"><span class="eyebrow">DANH BẠ ĐIỂM ĐẾN</span><h1>Khám phá địa điểm</h1><p>Tìm kiếm và lựa chọn nơi bạn muốn ghé thăm tại Ninh Bình.</p></div></section>
<section class="section container">
    <form class="filter-panel" method="get" action="<?= e(url('location')) ?>">
        <label class="search-field"><span>⌕</span><input type="search" name="q" value="<?= e($keyword) ?>" placeholder="Bạn muốn tìm địa điểm nào?"></label>
        <label class="select-field"><span class="sr-only">Danh mục</span><select name="category"><option value="0">Tất cả danh mục</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= $selectedCategory === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
        <button class="button button-primary" type="submit">Tìm kiếm</button>
        <?php if ($keyword !== '' || $selectedCategory > 0): ?><a class="clear-filter" href="<?= e(url('location')) ?>">Xóa lọc</a><?php endif; ?>
    </form>
    <div class="results-line"><strong><?= count($locations) ?> địa điểm</strong><span>Kết quả phù hợp với lựa chọn của bạn</span></div>
    <div class="card-grid">
        <?php foreach ($locations as $location): ?>
            <article class="place-card">
                <a class="place-image" href="<?= e(url('location/show/' . $location['id'])) ?>"><img src="<?= e(image_source($location['image_url'])) ?>" alt="<?= e($location['name']) ?>" loading="lazy"><span class="image-tag"><?= e($location['category_name'] ?: 'Điểm đến') ?></span></a>
                <div class="place-body"><h3><a href="<?= e(url('location/show/' . $location['id'])) ?>"><?= e($location['name']) ?></a></h3><p class="muted location-address">⌖ <?= e($location['address']) ?></p><p class="place-description"><?= e(mb_strimwidth($location['description'], 0, 125, '…', 'UTF-8')) ?></p><div class="place-meta"><span class="stars">★ <?= number_format((float) $location['average_rating'], 1) ?></span><span><?= (int) $location['comment_count'] ?> đánh giá</span></div></div>
            </article>
        <?php endforeach; ?>
    </div>
    <?php if (!$locations): ?><div class="empty-state"><div class="empty-icon">⌕</div><h3>Chưa tìm thấy địa điểm phù hợp</h3><p>Hãy đổi từ khóa hoặc chọn danh mục khác nhé.</p><a class="button button-outline" href="<?= e(url('location')) ?>">Xem tất cả địa điểm</a></div><?php endif; ?>
</section>
