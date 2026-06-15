<section class="section product-page">
    <?php if ($category): ?>
        <div class="section-title product-page-title">
            <div>
                <span class="eyebrow">Danh mục</span>
                <h2><?= htmlspecialchars($category['name']) ?></h2>
                <p><?= htmlspecialchars($category['description']) ?></p>
            </div>
            <div class="title-actions">
                <span class="product-count"><?= count($products) ?> sản phẩm</span>
                <a class="btn secondary" href="index.php?page=products">Tất cả sản phẩm</a>
            </div>
        </div>

        <?php if (count($products) > 0): ?>
            <div class="grid product-grid">
                <?php foreach ($products as $product): ?>
                    <?php require __DIR__ . '/partials/product-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Danh mục này chưa có sản phẩm</h3>
                <a class="btn" href="index.php?page=products">Xem sản phẩm khác</a>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <h2>Danh mục không tồn tại</h2>
            <a class="btn" href="index.php">Về trang chủ</a>
        </div>
    <?php endif; ?>
</section>
