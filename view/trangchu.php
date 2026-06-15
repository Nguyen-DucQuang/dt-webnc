<section class="home-hero">
    <div class="hero-shell">
        <aside class="hero-categories">
            <h3>Danh mục</h3>
            <?php foreach ($categories as $category): ?>
                <a href="index.php?page=category&id=<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </a>
            <?php endforeach; ?>
        </aside>

        <div class="hero">
            <div class="hero-content">
                <span class="hero-kicker">Cửa hàng công nghệ</span>
                <h1>TechStore</h1>
                <p>Mua sắm điện thoại, laptop và phụ kiện chính hãng với mức giá tốt, giao hàng nhanh và bảo hành rõ ràng.</p>
                <div class="hero-actions">
                    <a class="btn" href="index.php?page=products">Xem sản phẩm</a>
                    <a class="btn secondary" href="index.php?page=products">Mua ngay</a>
                </div>
            </div>
        </div>

        <aside class="hero-deals">
            <div>
                <span>Sản phẩm nổi bật</span>
                <strong><?= count($featuredProducts) ?></strong>
            </div>
            <div>
                <span>Danh mục</span>
                <strong><?= count($categories) ?></strong>
            </div>
        </div>
    </div>
</section>

<section class="service-strip reveal">
    <div class="service-item">
        <strong>Giao hàng nhanh</strong>
        <span>Nhận hàng tiện lợi</span>
    </div>
    <div class="service-item">
        <strong>Bảo hành rõ ràng</strong>
        <span>Yên tâm mua sắm</span>
    </div>
    <div class="service-item">
        <strong>Hỗ trợ 24/7</strong>
        <span>Tư vấn khi cần</span>
    </div>
    <div class="service-item">
        <strong>Sản phẩm chính hãng</strong>
        <span>Thông tin minh bạch</span>
    </div>
</section>

<section class="section reveal compact-section">
    <div class="section-title section-title-bar">
        <div>
            <h2>Danh mục sản phẩm</h2>
        </div>
    </div>
    <div class="category-grid">
        <?php foreach ($categories as $category): ?>
            <a class="category-card" href="index.php?page=category&id=<?= $category['id'] ?>">
                <h3><?= htmlspecialchars($category['name']) ?></h3>
                <p><?= htmlspecialchars($category['description']) ?></p>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section reveal compact-section">
    <div class="section-title section-title-bar">
        <div>
            <h2>Sản phẩm nổi bật</h2>
        </div>
        <a class="btn secondary" href="index.php?page=products">Tất cả sản phẩm</a>
    </div>
    <div class="grid">
        <?php foreach ($featuredProducts as $product): ?>
            <?php require __DIR__ . '/partials/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
