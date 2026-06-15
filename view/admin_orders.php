<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý đơn hàng</h2>
            <p>Cập nhật trạng thái: chờ xác nhận, xác nhận, đang giao, đã giao, thành công.</p>
        </div>
    </div>

    <?php if (!empty($message)): ?><div class="notice">Đã cập nhật đơn hàng.</div><?php endif; ?>

    <div class="table-wrap">
        <table class="admin-table">
            <thead><tr><th>Mã</th><th>Khách hàng</th><th>Người nhận</th><th>Sản phẩm</th><th>Tổng</th><th>Trạng thái</th><th>Cập nhật</th></tr></thead>
            <tbody>
                <?php if (empty($orders)): ?><tr><td colspan="7">Chưa có đơn hàng.</td></tr><?php endif; ?>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>#<?= (int) $order['id'] ?></td>
                        <td><?= htmlspecialchars($order['user_name'] ?? '') ?><p><?= htmlspecialchars($order['user_email'] ?? '') ?></p></td>
                        <td><?= htmlspecialchars($order['receiver_name'] ?? '') ?><p><?= htmlspecialchars($order['phone']) ?> - <?= htmlspecialchars($order['address']) ?></p></td>
                        <td>
                            <ul class="cart-summary-list">
                                <?php foreach ($order['items'] as $item): ?><li><?= htmlspecialchars($item['product_name']) ?> <strong>x<?= (int) $item['quantity'] ?></strong></li><?php endforeach; ?>
                            </ul>
                        </td>
                        <td><?= number_format($order['total'], 0, ',', '.') ?>đ</td>
                        <td><span class="status-badge <?= htmlspecialchars($order['status'] ?? 'pending') ?>"><?= htmlspecialchars($order['status'] ?? 'pending') ?></span></td>
                        <td>
                            <form class="status-form" action="<?= htmlspecialchars($adminBase) ?>?page=order-update" method="post">
                                <input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                                <select name="status">
                                    <?php foreach (['pending' => 'Chờ xác nhận', 'confirmed' => 'Xác nhận', 'shipping' => 'Đang giao', 'delivered' => 'Đã giao', 'completed' => 'Thành công'] as $value => $label): ?>
                                        <option value="<?= $value ?>" <?= ($order['status'] ?? 'pending') === $value ? 'selected' : '' ?>><?= $label ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button class="btn secondary" type="submit">Lưu</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
