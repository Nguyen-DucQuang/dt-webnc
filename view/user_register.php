<section class="section">
    <div class="auth-panel">
        <span class="eyebrow">Khách hàng</span>
        <h1>Đăng ký</h1>
        <p>Tạo tài khoản để mua hàng, xem lịch sử đơn hàng và nhận thông báo từ cửa hàng.</p>

        <?php if (!empty($error)): ?>
            <div class="notice danger-notice">
                <?php if ($error === 'exists'): ?>
                    Email này đã được đăng ký.
                <?php elseif ($error === 'email'): ?>
                    Email không hợp lệ.
                <?php elseif ($error === 'password'): ?>
                    Mật khẩu phải dài 8 - 15 ký tự, có chữ thường, chữ hoa, số và ký tự đặc biệt.
                <?php elseif ($error === 'confirm'): ?>
                    Xác nhận mật khẩu không khớp.
                <?php else: ?>
                    Vui lòng nhập đầy đủ thông tin.
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form class="product-form auth-form" action="<?= htmlspecialchars($publicBase) ?>?page=register" method="post" data-register-form>
            <label>
                Họ tên
                <input type="text" name="name" autocomplete="name" required>
            </label>

            <label>
                Email
                <input type="email" name="email" autocomplete="email" required>
            </label>

            <label>
                Mật khẩu
                <span class="password-field">
                    <input type="password" name="password" autocomplete="new-password" minlength="8" required data-password-rules>
                    <button class="password-toggle" type="button" aria-label="Hiện mật khẩu" title="Hiện mật khẩu" data-password-toggle>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </span>
                <small class="password-hint" data-password-hint>8 - 15 ký tự, gồm chữ thường, chữ hoa, số và ký tự đặc biệt.</small>
            </label>

            <label>
                Xác nhận mật khẩu
                <span class="password-field">
                    <input type="password" name="confirm_password" autocomplete="new-password" minlength="8" required data-password-confirm>
                    <button class="password-toggle" type="button" aria-label="Hiện mật khẩu" title="Hiện mật khẩu" data-password-toggle>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </span>
            </label>

            <button class="btn" type="submit">Đăng ký</button>
            <p class="login-hint">Đã có tài khoản? <a href="<?= htmlspecialchars($publicBase) ?>?page=login">Đăng nhập</a>.</p>
        </form>
    </div>
</section>
