<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Khuyến mãi sản phẩm</h2>
            <p>Thiết lập khuyến mãi theo sản phẩm và thời gian.</p>
        </div>
    </div>

    <?php if (!empty($message)): ?><div class="notice">Đã cập nhật khuyến mãi.</div><?php endif; ?>

    <form class="product-form admin-inline-form" action="<?= htmlspecialchars($adminBase) ?>?page=promotion-save" method="post">
        <label>Sản phẩm
            <select name="product_id" required>
                <?php foreach ($products as $product): ?>
                    <option value="<?= (int) $product['id'] ?>"><?= htmlspecialchars($product['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="form-grid">
            <label>Tên khuyến mãi<input type="text" name="title" required></label>
            <label>Giá khuyến mãi<input type="number" name="sale_price" min="0" required></label>
            <label>Bắt đầu<input type="date" name="start_at" required></label>
            <label>Kết thúc<input type="date" name="end_at" required></label>
        </div>
        <button class="btn" type="submit">Thêm khuyến mãi</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Sản phẩm</th><th>Tên</th><th>Giá KM</th><th>Thời gian</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
                <?php if (empty($promotions)): ?><tr><td colspan="6">Chưa có khuyến mãi.</td></tr><?php endif; ?>
                <?php foreach ($promotions as $promotion): ?>
                    <tr>
                        <td><?= htmlspecialchars($promotion['product_name']) ?></td>
                        <td><strong><?= htmlspecialchars($promotion['title']) ?></strong></td>
                        <td><?= number_format($promotion['sale_price'], 0, ',', '.') ?>đ</td>
                        <td><?= htmlspecialchars($promotion['start_at']) ?> - <?= htmlspecialchars($promotion['end_at']) ?></td>
                        <td><span class="status-badge <?= htmlspecialchars($promotion['status']) ?>">Hoạt động</span></td>
                        <td><a class="btn danger" href="<?= htmlspecialchars($adminBase) ?>?page=promotion-delete&id=<?= (int) $promotion['id'] ?>" onclick="return confirm('Xóa khuyến mãi này?')">Xóa</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
