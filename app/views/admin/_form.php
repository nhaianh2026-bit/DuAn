<form class="panel-form stack-form" method="post" action="<?= e($formAction) ?>">
    <?= csrf_field() ?>
    <label>Tên địa điểm<input type="text" name="name" maxlength="150" required value="<?= e($formData['name'] ?? '') ?>" placeholder="Ví dụ: Quần thể danh thắng Tràng An"></label>
    <label>Danh mục<select name="category_id"><option value="0">Chưa phân loại</option><?php foreach ($categories as $category): ?><option value="<?= (int) $category['id'] ?>" <?= (int) ($formData['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?></select></label>
    <label>Địa chỉ<input type="text" name="address" maxlength="255" required value="<?= e($formData['address'] ?? '') ?>" placeholder="Khu vực / xã, phường, Ninh Bình"></label>
    <label>Đường dẫn ảnh (không bắt buộc)<input type="url" name="image_url" value="<?= e($formData['image_url'] ?? '') ?>" placeholder="https://example.com/anh-dia-diem.jpg"><small class="field-help">Để trống nếu muốn sử dụng ảnh minh họa mặc định.</small></label>
    <label>Giới thiệu<textarea name="description" rows="7" minlength="10" required placeholder="Viết phần giới thiệu về địa điểm..."><?= e($formData['description'] ?? '') ?></textarea></label>
    <div class="form-actions"><a class="button button-outline" href="<?= e(url('admin/location')) ?>">Hủy</a><button class="button button-primary" type="submit"><?= e($formButton) ?></button></div>
</form>
