<section class="section container narrow-container"><div class="form-page-heading"><a class="back-link" href="<?= e(url('admin/location')) ?>">← Quay lại quản trị</a><span class="eyebrow">QUẢN LÝ NỘI DUNG</span><h1>Thêm địa điểm mới</h1><p class="muted">Nhập thông tin cơ bản của địa điểm du lịch.</p></div>
    <?php if ($errors): ?><div class="alert alert-danger"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <?php $formAction = url('admin/location/store'); $formButton = 'Lưu địa điểm'; $formData = $old; require APP_ROOT . '/app/views/admin/_form.php'; ?>
</section>
