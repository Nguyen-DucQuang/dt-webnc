<section class="section">
    <div class="auth-panel">
        <span class="eyebrow">Quản trị</span>
        <h1>Đăng nhập admin</h1>
        <p>Đăng nhập để thêm, sửa và xóa sản phẩm trong cửa hàng.</p>

        <?php if ($error): ?>
            <div class="notice danger-notice">Tài khoản hoặc mật khẩu không đúng.</div>
        <?php endif; ?>

        <form class="product-form auth-form" action="<?= htmlspecialchars($adminBase) ?>?page=login-submit" method="post">
            <label>
                Tài khoản
                <input type="text" name="username" autocomplete="username" required>
            </label>

            <label>
                Mật khẩu
                <input type="password" name="password" autocomplete="current-password" required>
            </label>

            <button class="btn" type="submit">Đăng nhập</button>
        </form>
    </div>
</section>
