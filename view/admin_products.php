<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý sản phẩm</h2>
            <p>Thêm, sửa hoặc xóa sản phẩm đang hiển thị trên website.</p>
        </div>
        <a class="btn" href="<?= htmlspecialchars($adminBase) ?>?page=product-create">Thêm sản phẩm</a>
    </div>

    <?php if ($message): ?>
        <div class="notice">
            <?php if ($message === 'created'): ?>
                Đã thêm sản phẩm mới.
            <?php elseif ($message === 'updated'): ?>
                Đã cập nhật sản phẩm.
            <?php elseif ($message === 'deleted'): ?>
                Đã xóa sản phẩm.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Nổi bật</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($product['name']) ?></strong>
                            <p><?= htmlspecialchars($product['description']) ?></p>
                        </td>
                        <td><?= htmlspecialchars($product['category_name'] ?? '') ?></td>
                        <td><?= number_format($product['price'], 0, ',', '.') ?>đ</td>
                        <td><?= (int) ($product['stock'] ?? 0) ?></td>
                        <td><?= (int) $product['featured'] === 1 ? 'Có' : 'Không' ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="<?= htmlspecialchars($adminBase) ?>?page=product-edit&id=<?= $product['id'] ?>">Sửa</a>
                                <a class="btn danger" href="<?= htmlspecialchars($adminBase) ?>?page=product-delete&id=<?= $product['id'] ?>" onclick="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?')">Xóa</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
