<section class="section">
    <div class="section-title">
        <div>
            <span class="eyebrow">Admin</span>
            <h2><?= $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h2>
        </div>
        <a class="btn secondary" href="<?= htmlspecialchars($adminBase) ?>?page=products">Quay lại</a>
    </div>

    <form class="product-form" action="<?= htmlspecialchars($adminBase) ?>?page=product-save" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?= (int) ($product['id'] ?? 0) ?>">
        <input type="hidden" name="existing_image" value="<?= htmlspecialchars($product['image'] ?? '') ?>">

        <label>
            Tên sản phẩm
            <input type="text" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>
        </label>

        <label>
            Danh mục
            <select name="category_id" required>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= (int) ($product['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($category['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <div class="form-grid">
            <label>
                Giá bán
                <input type="number" name="price" min="0" value="<?= (int) ($product['price'] ?? 0) ?>" required>
            </label>

            <label>
                Giá cũ
                <input type="number" name="old_price" min="0" value="<?= (int) ($product['old_price'] ?? 0) ?>" required>
            </label>

            <label>
                Số lượng
                <input type="number" name="stock" min="0" value="<?= (int) ($product['stock'] ?? 10) ?>" required>
            </label>
        </div>

        <div class="image-upload-field">
            <div class="image-upload-preview">
                <img src="<?= htmlspecialchars($product['image'] ?? '') ?>" alt="Ảnh sản phẩm" data-image-preview>
                <span data-image-placeholder>Chưa có ảnh</span>
            </div>
            <div class="image-upload-controls">
                <span>Hình ảnh sản phẩm</span>
                <label class="round-upload-btn" title="Tải hình ảnh từ máy">
                    <input type="file" name="image_file" accept="image/*" data-image-input>
                    <span class="folder-icon" aria-hidden="true"></span>
                </label>
                <small data-file-name>Chọn ảnh từ máy hoặc dán link ảnh bên dưới.</small>
            </div>
        </div>

        <label>
            Link ảnh
            <input type="url" name="image" value="<?= htmlspecialchars($product['image'] ?? '') ?>" placeholder="https://... hoặc để trống nếu đã tải ảnh lên">
        </label>

        <label>
            Mô tả
            <textarea name="description" rows="5" required><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
        </label>

        <label class="check-row">
            <input type="checkbox" name="featured" value="1" <?= (int) ($product['featured'] ?? 0) === 1 ? 'checked' : '' ?>>
            Hiển thị ở sản phẩm nổi bật
        </label>

        <button class="btn" type="submit">Lưu sản phẩm</button>
    </form>
</section>
