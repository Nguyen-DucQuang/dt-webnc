<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý voucher</h2>
            <p>Tạo voucher theo số lượng và thời hạn sử dụng.</p>
        </div>
    </div>

    <?php if (!empty($message)): ?><div class="notice">Đã cập nhật voucher.</div><?php endif; ?>

    <form class="product-form admin-inline-form" action="<?= htmlspecialchars($adminBase) ?>?page=voucher-save" method="post">
        <div class="form-grid">
            <label>Mã voucher<input type="text" name="code" required></label>
            <label>Loại giảm
                <select name="discount_type">
                    <option value="percent">Phần trăm</option>
                    <option value="fixed">Số tiền</option>
                </select>
            </label>
            <label>Giá trị<input type="number" name="discount_value" min="0" required></label>
            <label>Số lượng<input type="number" name="quantity" min="0" required></label>
            <label>Thời hạn<input type="date" name="expires_at" required></label>
            <label>Trạng thái
                <select name="status">
                    <option value="active">Hoạt động</option>
                    <option value="locked">Khóa</option>
                </select>
            </label>
        </div>
        <button class="btn" type="submit">Thêm voucher</button>
    </form>

    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Mã</th><th>Giảm</th><th>Số lượng</th><th>Thời hạn</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
            <tbody>
                <?php if (empty($vouchers)): ?><tr><td colspan="6">Chưa có voucher.</td></tr><?php endif; ?>
                <?php foreach ($vouchers as $voucher): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($voucher['code']) ?></strong></td>
                        <td><?= $voucher['discount_type'] === 'percent' ? (int) $voucher['discount_value'] . '%' : number_format($voucher['discount_value'], 0, ',', '.') . 'đ' ?></td>
                        <td><?= (int) $voucher['quantity'] ?></td>
                        <td><?= htmlspecialchars($voucher['expires_at']) ?></td>
                        <td><span class="status-badge <?= htmlspecialchars($voucher['status']) ?>"><?= $voucher['status'] === 'active' ? 'Hoạt động' : 'Khóa' ?></span></td>
                        <td><a class="btn danger" href="<?= htmlspecialchars($adminBase) ?>?page=voucher-delete&id=<?= (int) $voucher['id'] ?>" onclick="return confirm('Xóa voucher này?')">Xóa</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
