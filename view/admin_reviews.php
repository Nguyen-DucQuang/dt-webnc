<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý đánh giá</h2>
            <p>Xem, ẩn hoặc xóa đánh giá sản phẩm.</p>
        </div>
    </div>

    <?php if (!empty($message)): ?><div class="notice">Đã cập nhật đánh giá.</div><?php endif; ?>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Khách hàng</th>
                    <th>Sao</th>
                    <th>Nội dung</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reviews)): ?><tr><td colspan="6">Chưa có đánh giá.</td></tr><?php endif; ?>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?= htmlspecialchars($review['product_name'] ?? 'Sản phẩm đã xóa') ?></td>
                        <td><?= htmlspecialchars($review['user_name'] ?? 'Khách') ?></td>
                        <td><?= (int) $review['rating'] ?>/5</td>
                        <td><p><?= htmlspecialchars($review['comment'] ?? '') ?></p></td>
                        <td><span class="status-badge <?= htmlspecialchars($review['status']) ?>"><?= $review['status'] === 'hidden' ? 'Đã ẩn' : 'Hiển thị' ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="<?= htmlspecialchars($adminBase) ?>?page=review-toggle&id=<?= (int) $review['id'] ?>"><?= $review['status'] === 'hidden' ? 'Hiện' : 'Ẩn' ?></a>
                                <a class="btn danger" href="<?= htmlspecialchars($adminBase) ?>?page=review-delete&id=<?= (int) $review['id'] ?>" onclick="return confirm('Xóa đánh giá này?')">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
