<section class="section product-page">
    <div class="section-title product-page-title">
        <div>
            <span class="eyebrow">Cửa hàng</span>
            <h2>Sản phẩm</h2>
            <?php if ($keyword !== ''): ?>
                <p>Kết quả tìm kiếm cho từ khóa: <strong><?= htmlspecialchars($keyword) ?></strong></p>
            <?php else: ?>
                <p>Khám phá điện thoại, laptop và phụ kiện chính hãng đang có tại TechStore.</p>
            <?php endif; ?>
        </div>
        <span class="product-count"><?= count($products) ?> sản phẩm</span>
    </div>

    <?php if (count($products) > 0): ?>
        <div class="grid product-grid">
            <?php foreach ($products as $product): ?>
                <?php require __DIR__ . '/partials/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h3>Không tìm thấy sản phẩm</h3>
            <p>Hãy thử tìm bằng từ khóa khác.</p>
            <a class="btn" href="index.php?page=products">Xem tất cả</a>
        </div>
    <?php endif; ?>
</section>
