<section class="section">
    <div class="auth-panel">
        <span class="eyebrow">Khách hàng</span>
        <h1>Đăng nhập</h1>
        <p>Đăng nhập để theo dõi giỏ hàng, lịch sử mua hàng và quá trình giao hàng.</p>

        <?php if (!empty($message) && $message === 'registered'): ?>
            <div class="notice">Đăng ký thành công. Bạn có thể đăng nhập ngay.</div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="notice danger-notice">Email hoặc mật khẩu không đúng.</div>
        <?php endif; ?>

        <form class="product-form auth-form" action="<?= htmlspecialchars($publicBase) ?>?page=login" method="post">
            <label>
                Email
                <input type="email" name="email" autocomplete="email" required>
            </label>

            <label>
                Mật khẩu
                <span class="password-field">
                    <input type="password" name="password" autocomplete="current-password" required>
                    <button class="password-toggle" type="button" aria-label="Hiện mật khẩu" title="Hiện mật khẩu" data-password-toggle>
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </span>
            </label>

            <button class="btn" type="submit">Đăng nhập</button>
            <p class="login-hint">Chưa có tài khoản? <a href="<?= htmlspecialchars($publicBase) ?>?page=register">Đăng ký ngay</a>.</p>
        </form>
    </div>
</section>
