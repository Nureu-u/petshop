<?php /** Đăng ký. Biến từ AuthController::register: $errors, $old */ ?>
<div class="auth-wrap">
    <section class="card auth-card">
        <h1>Tạo tài khoản</h1>
        <p class="lead">Đăng ký để đặt mua thú cưng và sản phẩm.</p>
        <form method="post" action="<?= e(url('auth/register')) ?>">
            <?= csrf_field() ?>
            <label>Họ tên <span class="req">*</span>
                <input name="full_name" value="<?= val($old, 'full_name') ?>" maxlength="100" autocomplete="name" required>
                <?= field_error($errors, 'full_name') ?>
            </label>
            <label>Email <span class="req">*</span>
                <input type="email" name="email" value="<?= val($old, 'email') ?>" maxlength="150" autocomplete="email" required>
                <?= field_error($errors, 'email') ?>
            </label>
            <label>Số điện thoại <span class="req">*</span>
                <input name="phone" value="<?= val($old, 'phone') ?>" maxlength="20" inputmode="tel" autocomplete="tel" required>
                <?= field_error($errors, 'phone') ?>
            </label>
            <label>Mật khẩu (tối thiểu 8 ký tự) <span class="req">*</span>
                <span class="pw-field">
                    <input type="password" name="password" minlength="8" autocomplete="new-password" required>
                    <button type="button" class="pw-toggle" aria-label="Hiện mật khẩu" title="Hiện/ẩn mật khẩu"><svg class="eye" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24"><path d="M17.94 17.94A10.5 10.5 0 0 1 12 19c-6 0-10-7-10-7a18.5 18.5 0 0 1 4.06-5.06M9.9 4.24A9.9 9.9 0 0 1 12 5c6 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12A3 3 0 1 1 9.88 9.88"/><path d="M1 1l22 22"/></svg></button>
                </span>
                <?= field_error($errors, 'password') ?>
            </label>
            <label>Nhập lại mật khẩu <span class="req">*</span>
                <span class="pw-field">
                    <input type="password" name="password_confirm" autocomplete="new-password" required>
                    <button type="button" class="pw-toggle" aria-label="Hiện mật khẩu" title="Hiện/ẩn mật khẩu"><svg class="eye" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24"><path d="M17.94 17.94A10.5 10.5 0 0 1 12 19c-6 0-10-7-10-7a18.5 18.5 0 0 1 4.06-5.06M9.9 4.24A9.9 9.9 0 0 1 12 5c6 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12A3 3 0 1 1 9.88 9.88"/><path d="M1 1l22 22"/></svg></button>
                </span>
                <?= field_error($errors, 'password_confirm') ?>
            </label>
            <button class="btn block" type="submit">Đăng ký</button>
        </form>
        <div class="auth-links">
            <span>Đã có tài khoản? <a href="<?= e(url('auth/login')) ?>">Đăng nhập</a></span>
        </div>
    </section>
</div>
<?php require BASE_PATH . '/views/partials/password_toggle.php'; ?>
