<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý khách hàng</h2>
            <p>Xem, khóa tài khoản khách hàng và theo dõi hạng diamond, gold, silver.</p>
        </div>
    </div>

    <?php if (!empty($message)): ?><div class="notice">Đã cập nhật khách hàng.</div><?php endif; ?>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Ngày đăng ký</th>
                    <th>Hạng</th>
                    <th>Trạng thái</th>
                    <th>Sản phẩm trong giỏ</th>
                    <th>Đơn hàng</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="9">Chưa có tài khoản khách hàng nào.</td></tr>
                <?php endif; ?>

                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= (int) $user['id'] ?></td>
                        <td><strong><?= htmlspecialchars($user['name']) ?></strong></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($user['created_at'])) ?></td>
                        <td>
                            <span class="tier-badge <?= htmlspecialchars($user['tier']) ?>"><?= htmlspecialchars($user['tier']) ?></span>
                            <p><?= number_format($user['total_spent'], 0, ',', '.') ?>đ</p>
                        </td>
                        <td><span class="status-badge <?= htmlspecialchars($user['status'] ?? 'active') ?>"><?= ($user['status'] ?? 'active') === 'locked' ? 'Đã khóa' : 'Hoạt động' ?></span></td>
                        <td>
                            <?php if (empty($user['cart_items'])): ?>
                                <span class="muted-text">Giỏ hàng trống</span>
                            <?php else: ?>
                                <ul class="cart-summary-list">
                                    <?php foreach ($user['cart_items'] as $item): ?>
                                        <li><?= htmlspecialchars($item['name']) ?> <strong>x<?= (int) $item['quantity'] ?></strong></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (empty($user['orders'])): ?>
                                <span class="muted-text">Chưa có đơn hàng</span>
                            <?php else: ?>
                                <div class="order-summary-list">
                                    <?php foreach ($user['orders'] as $order): ?>
                                        <div class="order-summary">
                                            <strong>#<?= (int) $order['id'] ?> - <?= number_format($order['total'], 0, ',', '.') ?>đ</strong>
                                            <span>Người nhận: <?= htmlspecialchars($order['receiver_name'] ?? '') ?></span>
                                            <span><?= htmlspecialchars($order['phone']) ?></span>
                                            <span><?= htmlspecialchars($order['address']) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn danger" href="<?= htmlspecialchars($adminBase) ?>?page=user-toggle&id=<?= (int) $user['id'] ?>"><?= ($user['status'] ?? 'active') === 'locked' ? 'Mở khóa' : 'Khóa' ?></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
