<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Thanh toán</span>
            <h2>Giỏ hàng</h2>
            <p>Kiểm tra sản phẩm, điều chỉnh số lượng, nhập thông tin nhận hàng và áp dụng voucher giảm giá.</p>
        </div>
        <a class="btn secondary" href="index.php?page=products">Mua thêm</a>
    </div>

    <?php if (!empty($message) && $message === 'ordered'): ?>
        <div class="notice">Đặt hàng thành công. Cảm ơn bạn đã mua hàng.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="notice danger-notice">
            <?php if ($error === 'stock'): ?>
                Một số sản phẩm không còn đủ số lượng trong kho.
            <?php elseif ($error === 'empty'): ?>
                Giỏ hàng đang trống.
            <?php elseif ($error === 'voucher'): ?>
                Voucher không hợp lệ, hết hạn hoặc đã hết số lượng.
            <?php else: ?>
                Vui lòng nhập đầy đủ tên người nhận, địa chỉ và số điện thoại.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (count($cartItems) > 0): ?>
        <?php foreach ($cartItems as $item): ?>
            <div class="cart-row">
                <img src="<?= htmlspecialchars($item['product']['image']) ?>" alt="<?= htmlspecialchars($item['product']['name']) ?>">
                <div>
                    <strong><?= htmlspecialchars($item['product']['name']) ?></strong>
                    <p><?= number_format($item['product']['price'], 0, ',', '.') ?>đ mỗi sản phẩm</p>
                    <p>Còn trong kho: <?= (int) ($item['product']['stock'] ?? 0) ?></p>
                </div>

                <div class="quantity-control" aria-label="Cập nhật số lượng">
                    <a class="quantity-btn" href="index.php?page=update-cart&id=<?= (int) $item['product']['id'] ?>&action=decrease" aria-label="Giảm số lượng">-</a>
                    <strong><?= (int) $item['quantity'] ?></strong>
                    <?php if ((int) $item['quantity'] < (int) ($item['product']['stock'] ?? 0)): ?>
                        <a class="quantity-btn" href="index.php?page=update-cart&id=<?= (int) $item['product']['id'] ?>&action=increase" aria-label="Tăng số lượng">+</a>
                    <?php else: ?>
                        <span class="quantity-btn disabled" aria-disabled="true">+</span>
                    <?php endif; ?>
                </div>

                <div class="cart-line-total">
                    <strong><?= number_format($item['subtotal'], 0, ',', '.') ?>đ</strong>
                    <a class="btn secondary" href="index.php?page=remove-cart&id=<?= (int) $item['product']['id'] ?>">Xóa</a>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="cart-total">Tổng tạm tính: <?= number_format($total, 0, ',', '.') ?>đ</div>

        <?php if ($isUser): ?>
            <form class="product-form checkout-form" action="<?= htmlspecialchars($publicBase) ?>?page=checkout" method="post">
                <h3>Thông tin đặt hàng</h3>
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

                <button class="btn" type="submit">Thanh toán</button>
            </form>
        <?php else: ?>
            <div class="notice">Bạn cần <a href="<?= htmlspecialchars($publicBase) ?>?page=login">đăng nhập</a> để mua hàng.</div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <h3>Giỏ hàng đang trống</h3>
            <p>Chọn vài sản phẩm để xem giỏ hàng hoạt động.</p>
            <a class="btn" href="index.php?page=products">Xem sản phẩm</a>
        </div>
    <?php endif; ?>
</section>
