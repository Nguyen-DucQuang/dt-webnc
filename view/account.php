<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Tài khoản</span>
            <h2>Thông tin người dùng</h2>
            <p>Xem hồ sơ, giỏ hàng, lịch sử mua hàng, thông báo admin gửi và quá trình giao hàng.</p>
        </div>
        <a class="btn danger" href="<?= htmlspecialchars($publicBase) ?>?page=logout">Đăng xuất</a>
    </div>

    <?php if ($message === 'updated'): ?>
        <div class="notice">Đã cập nhật thông tin cá nhân.</div>
    <?php elseif ($message === 'cancelled'): ?>
        <div class="notice">Đã hủy đơn hàng.</div>
    <?php elseif ($message === 'cancel_failed'): ?>
        <div class="notice danger-notice">Không thể hủy đơn hàng này vì đơn đã chuyển sang bước giao hàng.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="notice danger-notice">
            <?php if ($error === 'missing'): ?>
                Vui lòng nhập đầy đủ họ tên và email.
            <?php elseif ($error === 'email'): ?>
                Email không hợp lệ.
            <?php elseif ($error === 'exists'): ?>
                Email này đã được sử dụng bởi tài khoản khác.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="account-layout">
        <aside class="account-card">
            <div class="account-avatar" aria-hidden="true">
                <?= htmlspecialchars(mb_strtoupper(mb_substr($user['name'] ?: 'U', 0, 1, 'UTF-8'), 'UTF-8')) ?>
            </div>
            <?php
                $tier = $user['tier'] ?? 'silver';
                $tierLabels = ['silver' => 'Silver', 'gold' => 'Gold', 'diamond' => 'Diamond'];
            ?>
            <h3 class="account-name">
                <span><?= htmlspecialchars($user['name']) ?></span>
                <span class="tier-badge <?= htmlspecialchars($tier) ?>"><?= htmlspecialchars($tierLabels[$tier] ?? $tier) ?></span>
            </h3>
            <p><?= htmlspecialchars($user['email']) ?></p>
            <ul class="account-meta">
                <li><span>Mã tài khoản</span><strong>#<?= (int) $user['id'] ?></strong></li>
                <li><span>Sản phẩm trong giỏ</span><strong><?= array_sum(array_column($cartItems, 'quantity')) ?></strong></li>
                <li><span>Đơn hàng đã đặt</span><strong><?= count($orders) ?></strong></li>
                <li><span>Thông báo</span><strong><?= count($messages ?? []) ?></strong></li>
            </ul>
        </aside>

        <div class="account-panels">
            <section class="account-panel">
                <div class="panel-title"><h3>Thông tin cá nhân</h3></div>
                <form class="profile-form" action="<?= htmlspecialchars($publicBase) ?>?page=account-update" method="post">
                    <div class="form-grid">
                        <label>Họ tên<input type="text" name="name" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required></label>
                        <label>Số điện thoại<input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="Nhập số điện thoại"></label>
                        <label>Email<input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required></label>
                        <label>CCCD/CMND<input type="text" name="identity_number" value="<?= htmlspecialchars($user['identity_number'] ?? '') ?>" placeholder="Nhập CCCD hoặc CMND"></label>
                        <label>
                            Giới tính
                            <select name="gender">
                                <?php $gender = $user['gender'] ?? ''; ?>
                                <option value="" <?= $gender === '' ? 'selected' : '' ?>>Chọn giới tính</option>
                                <option value="Nam" <?= $gender === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Nữ" <?= $gender === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                                <option value="Khác" <?= $gender === 'Khác' ? 'selected' : '' ?>>Khác</option>
                            </select>
                        </label>
                        <label>Địa chỉ<input type="text" name="address" value="<?= htmlspecialchars($user['address'] ?? '') ?>" placeholder="Nhập địa chỉ"></label>
                    </div>
                    <button class="btn" type="submit">Lưu thông tin</button>
                </form>
            </section>

            <section class="account-panel">
                <div class="panel-title">
                    <h3>Giỏ hàng hiện tại</h3>
                    <a href="<?= htmlspecialchars($publicBase) ?>?page=cart">Xem giỏ hàng</a>
                </div>
                <?php if (empty($cartItems)): ?>
                    <p class="muted-text">Giỏ hàng của bạn đang trống.</p>
                <?php else: ?>
                    <ul class="account-list">
                        <?php foreach ($cartItems as $item): ?>
                            <li>
                                <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                <div>
                                    <strong><?= htmlspecialchars($item['name']) ?></strong>
                                    <span><?= number_format($item['price'], 0, ',', '.') ?>đ x <?= (int) $item['quantity'] ?></span>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="account-panel">
                <div class="panel-title"><h3>Thông báo từ admin</h3></div>
                <?php if (empty($messages)): ?>
                    <p class="muted-text">Bạn chưa có thông báo nào.</p>
                <?php else: ?>
                    <div class="message-list">
                        <?php foreach ($messages as $mail): ?>
                            <article class="message-item">
                                <strong><?= htmlspecialchars($mail['subject']) ?></strong>
                                <span><?= date('d/m/Y H:i', strtotime($mail['created_at'])) ?></span>
                                <p><?= nl2br(htmlspecialchars($mail['body'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <section class="account-panel">
                <div class="panel-title"><h3>Lịch sử mua hàng và giao hàng</h3></div>
                <?php if (empty($orders)): ?>
                    <p class="muted-text">Bạn chưa có đơn hàng nào.</p>
                <?php else: ?>
                    <div class="order-summary-list">
                        <?php foreach ($orders as $order): ?>
                            <?php $status = $order['status'] ?? 'pending'; ?>
                            <?php $steps = ['pending' => 'Chờ xác nhận', 'confirmed' => 'Đã xác nhận', 'shipping' => 'Đang giao', 'delivered' => 'Đã giao', 'completed' => 'Thành công']; ?>
                            <?php $currentStep = array_search($status, array_keys($steps), true); ?>
                            <div class="order-summary">
                                <strong>#<?= (int) $order['id'] ?> - <?= number_format($order['total'], 0, ',', '.') ?>đ</strong>
                                <span>Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span>
                                <span>Người nhận: <?= htmlspecialchars($order['receiver_name'] ?? '') ?></span>
                                <span><?= htmlspecialchars($order['phone']) ?></span>
                                <span><?= htmlspecialchars($order['address']) ?></span>
                                <?php if (!empty($order['voucher_code'])): ?>
                                    <span>Voucher: <?= htmlspecialchars($order['voucher_code']) ?>, giảm <?= number_format($order['discount_amount'], 0, ',', '.') ?>đ</span>
                                <?php endif; ?>
                                <div class="tracking-steps">
                                    <?php foreach ($steps as $value => $label): ?>
                                        <?php $stepIndex = array_search($value, array_keys($steps), true); ?>
                                        <span class="<?= $currentStep !== false && $currentStep >= $stepIndex && $status !== 'cancelled' ? 'is-done' : '' ?>"><?= $label ?></span>
                                    <?php endforeach; ?>
                                    <?php if ($status === 'cancelled'): ?><span class="is-cancelled">Đã hủy</span><?php endif; ?>
                                </div>
                                <ul>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <li><?= htmlspecialchars($item['product_name']) ?> x<?= (int) $item['quantity'] ?></li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php if (in_array($status, ['pending', 'confirmed'], true)): ?>
                                    <a class="btn danger" href="<?= htmlspecialchars($publicBase) ?>?page=order-cancel&id=<?= (int) $order['id'] ?>" onclick="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">Hủy mua hàng</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
</section>
