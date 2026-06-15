<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($pageTitle ?? 'Web bán hàng') ?> | TechStore</title>
    <link rel="icon" type="image/png" href="img/logotech.png">
    <link rel="apple-touch-icon" href="img/logotech.png">
    <link rel="stylesheet" href="assets/css/style.css?v=11">
    <script src="assets/js/app.js?v=4" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="topbar">
            <div class="topbar-inner">
                <span>Hotline: 0909 123 456</span>
                <span>Địa chỉ: 131 Nguyễn Trãi, Chợ Quán, Hồ Chí Minh 70000, Việt Nam</span>
            </div>
        </div>

        <div class="header-main">
            <div class="header-inner">
                <a class="brand" href="<?= htmlspecialchars($isAdminArea ? $adminBase : $publicBase) ?>" aria-label="TechStore">
                    <img class="brand-logo" src="img/logotech.png" alt="TechStore">
                </a>

                <?php if (!$isAdminArea): ?>
                    <form class="header-search" action="<?= htmlspecialchars($publicBase) ?>" method="get">
                        <input type="hidden" name="page" value="products">
                        <input type="search" name="q" placeholder="Tìm kiếm sản phẩm..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                        <button type="submit">Tìm kiếm</button>
                    </form>
                <?php endif; ?>

                <div class="header-actions">
                    <?php if (!$isAdminArea): ?>
                        <a class="header-cart" href="<?= htmlspecialchars($publicBase) ?>?page=cart">
                            <span class="cart-icon" aria-hidden="true"></span>
                            <span>Giỏ hàng</span>
                            <strong><?= (int) $cartCount ?></strong>
                        </a>
                        <?php if ($isUser): ?>
                            <a class="header-account" href="<?= htmlspecialchars($publicBase) ?>?page=account" aria-label="Thông tin tài khoản" title="Thông tin tài khoản">
                                <span class="account-icon" aria-hidden="true"></span>
                            </a>
                        <?php else: ?>
                            <a class="header-account" href="<?= htmlspecialchars($publicBase) ?>?page=login" aria-label="Đăng nhập" title="Đăng nhập">
                                <span class="account-icon" aria-hidden="true"></span>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="Mở menu">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>

        <nav class="navbar">
            <a class="category-trigger" href="<?= htmlspecialchars($isAdminArea ? $adminBase : $publicBase) ?>">
                <span></span>
                <?= $isAdminArea ? 'Bảng quản trị' : 'Danh mục sản phẩm' ?>
            </a>
            <div class="nav-links" id="site-navigation">
                <?php if ($isAdminArea): ?>
                    <a href="<?= htmlspecialchars($publicBase) ?>">Website</a>
                    <?php if ($isAdmin): ?>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=products">Sản phẩm</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=employees">Nhân viên</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=reviews">Đánh giá</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=users">Khách hàng</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=vouchers">Voucher</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=promotions">Khuyến mãi</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=orders">Đơn hàng</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=revenue">Doanh thu</a>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=logout">Đăng xuất</a>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($adminBase) ?>?page=login">Đăng nhập admin</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($publicBase) ?>">Trang chủ</a>
                    <a href="<?= htmlspecialchars($publicBase) ?>?page=products">Sản phẩm</a>
                    <a href="<?= htmlspecialchars($publicBase) ?>?page=about">Giới thiệu</a>
                    <a href="<?= htmlspecialchars($publicBase) ?>?page=terms">Điều khoản</a>
                    <?php if (!$isUser): ?>
                        <a class="nav-auth nav-login" href="<?= htmlspecialchars($publicBase) ?>?page=login">Đăng nhập</a>
                        <a class="nav-auth nav-register" href="<?= htmlspecialchars($publicBase) ?>?page=register">Đăng ký</a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <main>
