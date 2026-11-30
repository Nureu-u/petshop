<?php /** Đăng nhập. Biến từ AuthController::login: $errors, $old */ ?>
<div class="auth-wrap">
    <section class="card auth-card">
        <h1>Đăng nhập</h1>
        <p class="lead">Chào mừng bạn quay lại Pet Shop.</p>
        <?php if (isset($errors['login'])): ?><div class="alert error"><span><?= e($errors['login']) ?></span></div><?php endif; ?>
        <form method="post" action="<?= e(url('auth/login')) ?>">
            <?= csrf_field() ?>
            <label>Email <span class="req">*</span>
                <input type="email" name="email" value="<?= val($old, 'email') ?>" autocomplete="email" required autofocus>
            </label>
            <label>Mật khẩu <span class="req">*</span>
                <span class="pw-field">
                    <input type="password" name="password" autocomplete="current-password" required>
                    <button type="button" class="pw-toggle" aria-label="Hiện mật khẩu" title="Hiện/ẩn mật khẩu"><svg class="eye" viewBox="0 0 24 24"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="off" viewBox="0 0 24 24"><path d="M17.94 17.94A10.5 10.5 0 0 1 12 19c-6 0-10-7-10-7a18.5 18.5 0 0 1 4.06-5.06M9.9 4.24A9.9 9.9 0 0 1 12 5c6 0 10 7 10 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12A3 3 0 1 1 9.88 9.88"/><path d="M1 1l22 22"/></svg></button>
                </span>
            </label>
            <button class="btn block" type="submit">Đăng nhập</button>
        </form>
        <div class="auth-links">
            <a href="<?= e(url('auth/forgot')) ?>">Quên mật khẩu?</a>
            <span>Chưa có tài khoản? <a href="<?= e(url('auth/register')) ?>">Đăng ký</a></span>
        </div>
    </section>
</div>
<?php require BASE_PATH . '/views/partials/password_toggle.php'; ?>
