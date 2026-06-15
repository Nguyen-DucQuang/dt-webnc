<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Đặt hàng</span>
            <h2>Mua ngay</h2>
            <p>Nhập thông tin người nhận và áp dụng voucher nếu có.</p>
        </div>
        <a class="btn secondary" href="<?= htmlspecialchars($publicBase) ?>?page=products">Quay lại</a>
    </div>

    <?php if (!$product): ?>
        <div class="empty-state">
            <h3>Không tìm thấy sản phẩm</h3>
            <a class="btn" href="<?= htmlspecialchars($publicBase) ?>?page=products">Xem sản phẩm</a>
        </div>
    <?php elseif ((int) ($product['stock'] ?? 0) <= 0): ?>
        <div class="empty-state">
            <h3>Sản phẩm đã hết hàng</h3>
            <a class="btn" href="<?= htmlspecialchars($publicBase) ?>?page=products">Xem sản phẩm khác</a>
        </div>
    <?php else: ?>
        <?php if (!empty($error)): ?>
            <div class="notice danger-notice">
                <?php if ($error === 'stock'): ?>
                    Sản phẩm không còn đủ số lượng trong kho.
                <?php elseif ($error === 'voucher'): ?>
                    Voucher không hợp lệ, hết hạn hoặc đã hết số lượng.
                <?php else: ?>
                    Vui lòng nhập đầy đủ tên người nhận, địa chỉ và số điện thoại.
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="buy-now-layout">
            <div class="cart-row buy-now-product">
                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                <div>
                    <strong><?= htmlspecialchars($product['name']) ?></strong>
                    <p><?= number_format($product['price'], 0, ',', '.') ?>đ</p>
                    <p>Còn trong kho: <?= (int) $product['stock'] ?></p>
                </div>
                <strong>Số lượng: 1</strong>
            </div>

            <form class="product-form checkout-form" action="<?= htmlspecialchars($publicBase) ?>?page=buy-now-submit" method="post">
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">

                <label>
                    Tên người nhận
                    <input type="text" name="receiver_name" value="<?= htmlspecialchars($currentUserName) ?>" required>
                </label>

                <label>
                    Địa chỉ nhận hàng
                    <input type="text" name="address" placeholder="Nhập địa chỉ nhận hàng" required>
                </label>

                <label>
                    Số điện thoại
                    <input type="tel" name="phone" placeholder="Nhập số điện thoại" required>
                </label>

                <label>
                    Voucher giảm giá
                    <input type="text" name="voucher_code" placeholder="Nhập mã voucher nếu có">
                </label>

                <button class="btn" type="submit">Đặt hàng</button>
            </form>
        </div>
    <?php endif; ?>
</section>
