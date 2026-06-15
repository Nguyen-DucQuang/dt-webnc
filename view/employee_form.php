<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2><?= $employee ? 'Sửa nhân viên' : 'Thêm nhân viên' ?></h2>
        </div>
        <a class="btn secondary" href="<?= htmlspecialchars($adminBase) ?>?page=employees">Quay lại</a>
    </div>

    <form class="product-form" action="<?= htmlspecialchars($adminBase) ?>?page=employee-save" method="post">
        <input type="hidden" name="id" value="<?= (int) ($employee['id'] ?? 0) ?>">
        <label>Họ tên<input type="text" name="name" value="<?= htmlspecialchars($employee['name'] ?? '') ?>" required></label>
        <label>Email<input type="email" name="email" value="<?= htmlspecialchars($employee['email'] ?? '') ?>" required></label>
        <label>Số điện thoại<input type="tel" name="phone" value="<?= htmlspecialchars($employee['phone'] ?? '') ?>"></label>
        <label>Vai trò<input type="text" name="role" value="<?= htmlspecialchars($employee['role'] ?? '') ?>" placeholder="Bán hàng, kho, chăm sóc khách hàng..." required></label>
        <button class="btn" type="submit">Lưu nhân viên</button>
    </form>
</section>
