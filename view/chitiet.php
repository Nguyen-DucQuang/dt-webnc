<section class="section">
    <?php if ($product): ?>
        <article class="detail-panel">
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <div class="detail-copy">
                <?php if (!empty($product['category_name'])): ?>
                    <span class="eyebrow"><?= htmlspecialchars($product['category_name']) ?></span>
                <?php endif; ?>
                <h1><?= htmlspecialchars($product['name']) ?></h1>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <div class="price">
                    <strong><?= number_format($product['price'], 0, ',', '.') ?>đ</strong>
                    <del><?= number_format($product['old_price'], 0, ',', '.') ?>đ</del>
                </div>
                <p class="stock-line">Còn <?= (int) ($product['stock'] ?? 0) ?> sản phẩm</p>
                <ul class="detail-list">
                    <li>Bảo hành chính hãng 12 tháng</li>
                    <li>Đổi trả trong 7 ngày nếu lỗi từ nhà sản xuất</li>
                    <li>Hỗ trợ thanh toán khi nhận hàng</li>
                </ul>
                <div class="actions">
                    <?php if ((int) ($product['stock'] ?? 0) > 0): ?>
                        <a class="btn icon-btn" href="index.php?page=add-cart&id=<?= $product['id'] ?>" aria-label="Thêm vào giỏ hàng" title="Thêm vào giỏ hàng">
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <circle cx="8" cy="21" r="1"></circle>
                                <circle cx="19" cy="21" r="1"></circle>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"></path>
                            </svg>
                        </a>
                        <a class="btn" href="index.php?page=buy-now&id=<?= $product['id'] ?>">Mua ngay</a>
                    <?php else: ?>
                        <span class="btn disabled">Hết hàng</span>
                    <?php endif; ?>
                    <a class="btn secondary" href="index.php?page=products">Tiếp tục mua</a>
                </div>
            </div>
        </article>

        <section class="account-panel review-panel">
            <div class="panel-title">
                <h3>Bình luận, đánh giá sản phẩm</h3>
            </div>

            <?php if ($reviewMessage === 'created'): ?>
                <div class="notice">Cảm ơn bạn đã gửi đánh giá.</div>
            <?php elseif ($reviewMessage === 'missing'): ?>
                <div class="notice danger-notice">Vui lòng nhập nội dung đánh giá.</div>
            <?php endif; ?>

            <?php if ($isUser): ?>
                <form class="product-form review-form" action="index.php?page=review-submit" method="post">
                    <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                    <label>
                        Số sao
                        <select name="rating">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <option value="<?= $i ?>"><?= $i ?> sao</option>
                            <?php endfor; ?>
                        </select>
                    </label>
                    <label>
                        Nội dung
                        <textarea name="comment" rows="4" placeholder="Chia sẻ trải nghiệm của bạn..." required></textarea>
                    </label>
                    <button class="btn" type="submit">Gửi đánh giá</button>
                </form>
            <?php else: ?>
                <div class="notice">Bạn cần <a href="index.php?page=login">đăng nhập</a> để đánh giá sản phẩm.</div>
            <?php endif; ?>

            <div class="review-list">
                <?php if (empty($reviews)): ?>
                    <p class="muted-text">Chưa có đánh giá nào cho sản phẩm này.</p>
                <?php endif; ?>
                <?php foreach ($reviews as $review): ?>
                    <article class="review-item">
                        <strong><?= htmlspecialchars($review['user_name'] ?? 'Khách hàng') ?></strong>
                        <span><?= str_repeat('★', (int) $review['rating']) ?><?= str_repeat('☆', 5 - (int) $review['rating']) ?></span>
                        <p><?= htmlspecialchars($review['comment']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <?php if (count($relatedProducts) > 0): ?>
            <div class="section-title">
                <div>
                    <span class="eyebrow">Gợi ý thêm</span>
                    <h2>Sản phẩm liên quan</h2>
                </div>
            </div>
            <div class="grid">
                <?php foreach ($relatedProducts as $product): ?>
                    <?php require __DIR__ . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <h2>Không tìm thấy sản phẩm</h2>
            <a class="btn" href="index.php?page=products">Xem sản phẩm</a>
        </div>
    <?php endif; ?>
</section>
