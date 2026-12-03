<section class="section container narrow-container"><div class="form-page-heading"><a class="back-link" href="<?= e(url('admin/location')) ?>">← Quay lại quản trị</a><span class="eyebrow">QUẢN LÝ NỘI DUNG</span><h1>Chỉnh sửa địa điểm</h1><p class="muted">Cập nhật thông tin cho “<?= e($location['name']) ?>”.</p></div>
    <?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php $formAction = url('admin/location/update/' . $location['id']); $formButton = 'Cập nhật'; $formData = $old; require APP_ROOT . '/app/views/admin/_form.php'; ?>
</section>
