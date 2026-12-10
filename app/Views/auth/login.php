<h1 class="h3 mb-1">Đăng nhập</h1>
<p class="text-muted mb-4">Đăng nhập để đặt bàn, xem lịch sử và dùng AI tư vấn.</p>
<form method="post" action="<?= url('/login') ?>" class="vstack gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e((string) ($next ?? '/')) ?>">
    <div>
        <label class="form-label" for="email">Email</label>
        <input class="form-control" id="email" name="email" type="email" value="<?= e(old('email')) ?>" required autocomplete="email">
    </div>
    <div>
        <label class="form-label" for="password">Mật khẩu</label>
        <input class="form-control" id="password" name="password" type="password" required autocomplete="current-password">
    </div>
    <button class="btn btn-app btn-lg w-100" type="submit">Đăng nhập</button>
</form>
<p class="text-center text-muted mt-4 mb-0">Chưa có tài khoản? <a class="link-app text-decoration-none" href="<?= url('/register') ?>">Đăng ký</a></p>
