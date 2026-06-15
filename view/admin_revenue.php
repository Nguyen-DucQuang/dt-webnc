<section class="section revenue-page">
    <div class="section-title revenue-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý doanh thu</h2>
            <p>Doanh thu theo ngày, tháng, năm và thống kê hiệu quả bán sản phẩm.</p>
        </div>
    </div>

    <div class="metric-grid revenue-metrics">
        <div class="metric-card">
            <span>Hôm nay</span>
            <strong><?= number_format($stats['day'], 0, ',', '.') ?>đ</strong>
        </div>
        <div class="metric-card">
            <span>Tháng này</span>
            <strong><?= number_format($stats['month'], 0, ',', '.') ?>đ</strong>
        </div>
        <div class="metric-card">
            <span>Năm nay</span>
            <strong><?= number_format($stats['year'], 0, ',', '.') ?>đ</strong>
        </div>
    </div>

    <div class="revenue-grid">
        <section class="revenue-card">
            <div class="revenue-card-title">
                <h3>Sản phẩm bán chạy nhất</h3>
                <span>Theo số lượng đã bán</span>
            </div>
            <table class="admin-table compact-table revenue-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đã bán</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stats['top_products'])): ?>
                        <tr><td colspan="3" class="empty-cell">Chưa có dữ liệu bán hàng.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($stats['top_products'] as $item): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                            <td><?= (int) $item['sold'] ?></td>
                            <td><?= number_format($item['revenue'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="revenue-card">
            <div class="revenue-card-title">
                <h3>Sản phẩm bán chưa chạy</h3>
                <span>Cần theo dõi thêm</span>
            </div>
            <table class="admin-table compact-table revenue-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đã bán</th>
                        <th>Doanh thu</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($stats['slow_products'])): ?>
                        <tr><td colspan="3" class="empty-cell">Chưa có dữ liệu bán hàng.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($stats['slow_products'] as $item): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($item['product_name']) ?></strong></td>
                            <td><?= (int) $item['sold'] ?></td>
                            <td><?= number_format($item['revenue'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</section>
