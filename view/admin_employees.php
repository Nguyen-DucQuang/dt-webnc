<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2>Quản lý nhân viên</h2>
            <p>Thêm, xem và khóa tài khoản nhân viên nội bộ.</p>
        </div>
        <a class="btn" href="<?= htmlspecialchars($adminBase) ?>?page=employee-create">Thêm nhân viên</a>
    </div>

    <?php if (!empty($message)): ?><div class="notice">Đã cập nhật nhân viên.</div><?php endif; ?>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($employees)): ?>
                    <tr><td colspan="7">Chưa có nhân viên.</td></tr>
                <?php endif; ?>
                <?php foreach ($employees as $employee): ?>
                    <tr>
                        <td><?= (int) $employee['id'] ?></td>
                        <td><strong><?= htmlspecialchars($employee['name']) ?></strong></td>
                        <td><?= htmlspecialchars($employee['email']) ?></td>
                        <td><?= htmlspecialchars($employee['phone'] ?? '') ?></td>
                        <td><?= htmlspecialchars($employee['role']) ?></td>
                        <td><span class="status-badge <?= htmlspecialchars($employee['status']) ?>"><?= $employee['status'] === 'locked' ? 'Đã khóa' : 'Hoạt động' ?></span></td>
                        <td>
                            <div class="actions">
                                <a class="btn secondary" href="<?= htmlspecialchars($adminBase) ?>?page=employee-edit&id=<?= (int) $employee['id'] ?>">Sửa</a>
                                <a class="btn danger" href="<?= htmlspecialchars($adminBase) ?>?page=employee-toggle&id=<?= (int) $employee['id'] ?>"><?= $employee['status'] === 'locked' ? 'Mở khóa' : 'Khóa' ?></a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
