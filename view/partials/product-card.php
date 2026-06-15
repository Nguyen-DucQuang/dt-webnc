<article class="product-card">
    <a class="product-media" href="index.php?page=detail&id=<?= $product['id'] ?>">
        <?php if ((int) ($product['featured'] ?? 0) === 1): ?>
            <span class="badge">Nổi bật</span>
        <?php endif; ?>
        <?php if (!empty($product['old_price']) && (int) $product['old_price'] > (int) $product['price']): ?>
            <span class="sale-badge">Sale</span>
        <?php endif; ?>
        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </a>
    <div class="product-body">
        <?php if (!empty($product['category_name'])): ?>
            <span class="category-label"><?= htmlspecialchars($product['category_name']) ?></span>
        <?php endif; ?>
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <p><?= htmlspecialchars($product['description']) ?></p>
        <div class="price">
            <strong><?= number_format($product['price'], 0, ',', '.') ?>đ</strong>
            <del><?= number_format($product['old_price'], 0, ',', '.') ?>đ</del>
        </div>
        <p class="stock-line">Còn <?= (int) ($product['stock'] ?? 0) ?> sản phẩm</p>
        <div class="actions">
            <a class="btn secondary" href="index.php?page=detail&id=<?= $product['id'] ?>">Chi tiết</a>
            <?php if ((int) ($product['stock'] ?? 0) > 0): ?>
                <a class="btn icon-btn cart-add-btn" href="index.php?page=add-cart&id=<?= $product['id'] ?>" aria-label="Thêm vào giỏ hàng" title="Thêm vào giỏ hàng">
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
        </div>
    </div>
</article>
