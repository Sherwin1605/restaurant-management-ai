<h1 class="h3 mb-1">Đăng ký khách hàng</h1>
<p class="text-muted mb-4">Tạo tài khoản để lưu lịch sử đặt bàn và đơn hàng.</p>
<form method="post" action="<?= url('/register') ?>" class="vstack gap-3">
    <?= csrf_field() ?>
    <div>
        <label class="form-label" for="full_name">Họ và tên</label>
        <input class="form-control" id="full_name" name="full_name" value="<?= e(old('full_name')) ?>" required minlength="3">
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="email">Email</label>
            <input class="form-control" id="email" name="email" type="email" value="<?= e(old('email')) ?>" required autocomplete="email">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="phone">Số điện thoại</label>
            <input class="form-control" id="phone" name="phone" value="<?= e(old('phone')) ?>">
        </div>
    </div>
    <div>
        <label class="form-label" for="address">Địa chỉ (tùy chọn)</label>
        <input class="form-control" id="address" name="address" value="<?= e(old('address')) ?>">
    </div>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="password">Mật khẩu</label>
            <input class="form-control" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Nhập lại mật khẩu</label>
            <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
        </div>
    </div>
    <button class="btn btn-app btn-lg w-100" type="submit">Đăng ký</button>
</form>
<p class="text-center text-muted mt-4 mb-0">Đã có tài khoản? <a class="link-app text-decoration-none" href="<?= url('/login') ?>">Đăng nhập</a></p>
