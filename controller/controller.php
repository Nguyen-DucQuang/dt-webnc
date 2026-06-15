<?php

require_once __DIR__ . '/../model/xl_data.php';

class StoreController
{
    private $data;
    private $adminUsername = 'admin';
    private $adminPassword = 'admin123';
    private $publicBase;
    private $adminBase;
    private $isAdminArea;

    public function __construct($isAdminArea = false, $publicBase = 'index.php', $adminBase = 'admin.php')
    {
        $this->data = new StoreData();
        $this->isAdminArea = $isAdminArea;
        $this->publicBase = $publicBase;
        $this->adminBase = $adminBase;
    }

    public function home()
    {
        $categories = $this->data->getCategories();
        $featuredProducts = $this->data->getFeaturedProducts();
        $pageTitle = 'Trang chủ';

        $this->render('trangchu', compact('categories', 'featuredProducts', 'pageTitle'));
    }

    public function products()
    {
        $keyword = trim($_GET['q'] ?? '');
        $products = $this->data->searchProducts($keyword);
        $categories = $this->data->getCategories();
        $pageTitle = 'Sản phẩm';

        $this->render('sanpham', compact('products', 'categories', 'keyword', 'pageTitle'));
    }

    public function about()
    {
        $pageTitle = 'Giới thiệu';

        $this->render('about', compact('pageTitle'));
    }

    public function terms()
    {
        $pageTitle = 'Điều khoản';

        $this->render('terms', compact('pageTitle'));
    }

    public function category()
    {
        $categoryId = (int) ($_GET['id'] ?? 0);
        $category = $this->data->getCategoryById($categoryId);
        $products = $this->data->getProductsByCategory($categoryId);
        $categories = $this->data->getCategories();
        $pageTitle = $category ? $category['name'] : 'Danh mục';

        $this->render('danhmuc', compact('category', 'products', 'categories', 'pageTitle'));
    }

    public function detail()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->data->getProductById($id);
        $relatedProducts = $product ? $this->data->getProductsByCategory($product['category_id'], $id) : [];
        $reviews = $product ? $this->data->getVisibleReviewsByProduct((int) $product['id']) : [];
        $reviewMessage = $_GET['review'] ?? '';
        $pageTitle = $product ? $product['name'] : 'Không tìm thấy sản phẩm';

        $this->render('chitiet', compact('product', 'relatedProducts', 'reviews', 'reviewMessage', 'pageTitle'));
    }

    public function cart()
    {
        $cartItems = $this->getCartItems();
        $total = array_sum(array_column($cartItems, 'subtotal'));
        $error = $_GET['error'] ?? '';
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Giỏ hàng';

        $this->render('giohang', compact('cartItems', 'total', 'error', 'message', 'pageTitle'));
    }

    public function submitReview()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->publicBase . '?page=products');
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $rating = (int) ($_POST['rating'] ?? 5);
        $comment = trim($_POST['comment'] ?? '');

        if ($productId > 0 && $comment !== '') {
            $this->data->createReview((int) $_SESSION['user_id'], $productId, $rating, $comment);
            header('Location: ' . $this->publicBase . '?page=detail&id=' . $productId . '&review=created');
            exit;
        }

        header('Location: ' . $this->publicBase . '?page=detail&id=' . $productId . '&review=missing');
        exit;
    }

    public function account()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $user = $this->data->getUserById($userId);
        if (!$user) {
            $this->userLogout();
        }

        $cartItems = $this->data->getCartItemsByUser($userId);
        $orders = $this->data->getOrdersByUser($userId);
        $messages = $this->data->getMessagesByUser($userId);
        $user['total_spent'] = $this->data->getCustomerTotalSpent($userId);
        $user['tier'] = $this->data->getCustomerTier((int) $user['total_spent']);
        $message = $_GET['message'] ?? '';
        $error = $_GET['error'] ?? '';
        $pageTitle = 'Thông tin tài khoản';

        $this->render('account', compact('user', 'cartItems', 'orders', 'messages', 'message', 'error', 'pageTitle'));
    }

    public function accountUpdate()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->publicBase . '?page=account');
            exit;
        }

        $userId = (int) $_SESSION['user_id'];
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($name === '' || $email === '') {
            header('Location: ' . $this->publicBase . '?page=account&error=missing');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: ' . $this->publicBase . '?page=account&error=email');
            exit;
        }

        $existingUser = $this->data->getUserByEmail($email);
        if ($existingUser && (int) $existingUser['id'] !== $userId) {
            header('Location: ' . $this->publicBase . '?page=account&error=exists');
            exit;
        }

        $this->data->updateUserProfile($userId, $_POST);
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;

        header('Location: ' . $this->publicBase . '?page=account&message=updated');
        exit;
    }

    public function userLoginForm()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->userLogin();
        }

        if ($this->isUser()) {
            header('Location: ' . $this->publicBase);
            exit;
        }

        $error = $_GET['error'] ?? '';
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Dang nhap';

        $this->render('user_login', compact('error', 'message', 'pageTitle'));
    }

    public function userRegisterForm()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->userRegister();
        }

        if ($this->isUser()) {
            header('Location: ' . $this->publicBase);
            exit;
        }

        $error = $_GET['error'] ?? '';
        $pageTitle = 'Dang ky';

        $this->render('user_register', compact('error', 'pageTitle'));
    }

    public function userLogin()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = $this->data->getUserByEmail($email);

        if ($user && ($user['status'] ?? 'active') !== 'locked' && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $this->syncSessionCartToUser((int) $user['id']);
            header('Location: ' . $this->publicBase);
            exit;
        }

        header('Location: ' . $this->publicBase . '?page=login&error=invalid');
        exit;
    }

    public function userRegister()
    {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($name === '' || $email === '' || $password === '' || $confirmPassword === '') {
            header('Location: ' . $this->publicBase . '?page=register&error=missing');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: ' . $this->publicBase . '?page=register&error=email');
            exit;
        }

        if (strlen($password) < 8) {
            header('Location: ' . $this->publicBase . '?page=register&error=password');
            exit;
        }

        if ($password !== $confirmPassword) {
            header('Location: ' . $this->publicBase . '?page=register&error=confirm');
            exit;
        }

        if ($this->data->getUserByEmail($email)) {
            header('Location: ' . $this->publicBase . '?page=register&error=exists');
            exit;
        }

        $this->data->createUser([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        header('Location: ' . $this->publicBase . '?page=login&message=registered');
        exit;
    }

    public function userLogout()
    {
        unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
        header('Location: ' . $this->publicBase);
        exit;
    }

    public function addCart()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->data->getProductById($id);
        if ($product && (int) ($product['stock'] ?? 0) > 0) {
            $stock = (int) $product['stock'];
            if ($this->isUser()) {
                $currentQuantity = 0;
                foreach ($this->data->getCartItemsByUser((int) $_SESSION['user_id']) as $item) {
                    if ((int) $item['id'] === $id) {
                        $currentQuantity = (int) $item['quantity'];
                        break;
                    }
                }

                if ($currentQuantity < $stock) {
                    $this->data->addCartItem((int) $_SESSION['user_id'], $id);
                }
            } else {
                if (($_SESSION['cart'][$id] ?? 0) < $stock) {
                    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
                }
            }
        }

        header('Location: ' . $this->publicBase . '?page=cart');
        exit;
    }

    public function removeCart()
    {
        $id = (int) ($_GET['id'] ?? 0);
        if ($this->isUser()) {
            $this->data->removeCartItem((int) $_SESSION['user_id'], $id);
        } else {
            unset($_SESSION['cart'][$id]);
        }

        header('Location: ' . $this->publicBase . '?page=cart');
        exit;
    }

    public function updateCartQuantity()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $action = $_GET['action'] ?? '';
        $product = $this->data->getProductById($id);

        if (!$product || !in_array($action, ['increase', 'decrease'], true)) {
            header('Location: ' . $this->publicBase . '?page=cart');
            exit;
        }

        $stock = max(0, (int) ($product['stock'] ?? 0));

        if ($this->isUser()) {
            $currentQuantity = 0;
            foreach ($this->data->getCartItemsByUser((int) $_SESSION['user_id']) as $item) {
                if ((int) $item['id'] === $id) {
                    $currentQuantity = (int) $item['quantity'];
                    break;
                }
            }

            $newQuantity = $action === 'increase'
                ? min($stock, $currentQuantity + 1)
                : max(0, $currentQuantity - 1);
            $this->data->updateCartItemQuantity((int) $_SESSION['user_id'], $id, $newQuantity);
        } else {
            $currentQuantity = (int) ($_SESSION['cart'][$id] ?? 0);
            $newQuantity = $action === 'increase'
                ? min($stock, $currentQuantity + 1)
                : max(0, $currentQuantity - 1);

            if ($newQuantity > 0) {
                $_SESSION['cart'][$id] = $newQuantity;
            } else {
                unset($_SESSION['cart'][$id]);
            }
        }

        header('Location: ' . $this->publicBase . '?page=cart');
        exit;
    }

    public function checkout()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->publicBase . '?page=cart');
            exit;
        }

        $receiverName = trim($_POST['receiver_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $voucherCode = trim($_POST['voucher_code'] ?? '');

        if ($receiverName === '' || $address === '' || $phone === '') {
            header('Location: ' . $this->publicBase . '?page=cart&error=checkout');
            exit;
        }

        $result = $this->data->createOrderFromCart((int) $_SESSION['user_id'], $receiverName, $address, $phone, $voucherCode);
        if (!empty($result['success'])) {
            header('Location: ' . $this->publicBase . '?page=cart&message=ordered');
            exit;
        }

        header('Location: ' . $this->publicBase . '?page=cart&error=' . ($result['error'] ?? 'checkout'));
        exit;
    }

    public function buyNowForm()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->data->getProductById($id);
        $error = $_GET['error'] ?? '';
        $pageTitle = 'Mua ngay';

        $this->render('buy_now', compact('product', 'error', 'pageTitle'));
    }

    public function buyNowSubmit()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->publicBase . '?page=products');
            exit;
        }

        $productId = (int) ($_POST['product_id'] ?? 0);
        $receiverName = trim($_POST['receiver_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $voucherCode = trim($_POST['voucher_code'] ?? '');

        if ($receiverName === '' || $address === '' || $phone === '') {
            header('Location: ' . $this->publicBase . '?page=buy-now&id=' . $productId . '&error=checkout');
            exit;
        }

        $result = $this->data->createOrderForProduct((int) $_SESSION['user_id'], $productId, $receiverName, $address, $phone, $voucherCode);
        if (!empty($result['success'])) {
            header('Location: ' . $this->publicBase . '?page=cart&message=ordered');
            exit;
        }

        header('Location: ' . $this->publicBase . '?page=buy-now&id=' . $productId . '&error=' . ($result['error'] ?? 'checkout'));
        exit;
    }

    public function cancelOrder()
    {
        if (!$this->isUser()) {
            header('Location: ' . $this->publicBase . '?page=login');
            exit;
        }

        $orderId = (int) ($_GET['id'] ?? 0);
        $cancelled = $orderId > 0 && $this->data->cancelOrderByUser((int) $_SESSION['user_id'], $orderId);
        header('Location: ' . $this->publicBase . '?page=account&message=' . ($cancelled ? 'cancelled' : 'cancel_failed'));
        exit;
    }

    public function loginForm()
    {
        if ($this->isAdmin()) {
            header('Location: ' . $this->adminBase . '?page=products');
            exit;
        }

        $error = $_GET['error'] ?? '';
        $pageTitle = 'Đăng nhập quản trị';

        $this->render('admin_login', compact('error', 'pageTitle'));
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->adminBase . '?page=login');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === $this->adminUsername && $password === $this->adminPassword) {
            $_SESSION['is_admin'] = true;
            $_SESSION['admin_name'] = $username;
            header('Location: ' . $this->adminBase . '?page=products');
            exit;
        }

        header('Location: ' . $this->adminBase . '?page=login&error=1');
        exit;
    }

    public function logout()
    {
        unset($_SESSION['is_admin'], $_SESSION['admin_name']);
        header('Location: ' . $this->adminBase . '?page=login');
        exit;
    }

    public function adminProducts()
    {
        $this->requireAdmin();

        $products = $this->data->getProducts();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Quản lý sản phẩm';

        $this->render('admin_products', compact('products', 'message', 'pageTitle'));
    }

    public function adminUsers()
    {
        $this->requireAdmin();

        $users = $this->data->getUsersWithCartItems();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Quan ly tai khoan';

        $this->render('admin_users', compact('users', 'message', 'pageTitle'));
    }

    public function toggleUser()
    {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->data->toggleUserStatus($id);
            if ((int) ($_SESSION['user_id'] ?? 0) === $id) {
                unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
            }
        }
        header('Location: ' . $this->adminBase . '?page=users&message=status');
        exit;
    }

    public function adminEmployees()
    {
        $this->requireAdmin();
        $employees = $this->data->getEmployees();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Quan ly nhan vien';
        $this->render('admin_employees', compact('employees', 'message', 'pageTitle'));
    }

    public function employeeForm()
    {
        $this->requireAdmin();
        $id = (int) ($_GET['id'] ?? 0);
        $employee = $id > 0 ? $this->data->getEmployeeById($id) : null;
        $pageTitle = $employee ? 'Sua nhan vien' : 'Them nhan vien';
        $this->render('employee_form', compact('employee', 'pageTitle'));
    }

    public function saveEmployee()
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->data->saveEmployee($_POST);
        }
        header('Location: ' . $this->adminBase . '?page=employees&message=saved');
        exit;
    }

    public function toggleEmployee()
    {
        $this->requireAdmin();
        $this->data->toggleEmployeeStatus((int) ($_GET['id'] ?? 0));
        header('Location: ' . $this->adminBase . '?page=employees&message=status');
        exit;
    }

    public function adminReviews()
    {
        $this->requireAdmin();
        $reviews = $this->data->getReviews();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Quan ly danh gia';
        $this->render('admin_reviews', compact('reviews', 'message', 'pageTitle'));
    }

    public function toggleReview()
    {
        $this->requireAdmin();
        $this->data->toggleReviewStatus((int) ($_GET['id'] ?? 0));
        header('Location: ' . $this->adminBase . '?page=reviews&message=status');
        exit;
    }

    public function deleteReview()
    {
        $this->requireAdmin();
        $this->data->deleteReview((int) ($_GET['id'] ?? 0));
        header('Location: ' . $this->adminBase . '?page=reviews&message=deleted');
        exit;
    }

    public function adminVouchers()
    {
        $this->requireAdmin();
        $vouchers = $this->data->getVouchers();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Quan ly voucher';
        $this->render('admin_vouchers', compact('vouchers', 'message', 'pageTitle'));
    }

    public function saveVoucher()
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->data->saveVoucher($_POST);
        }
        header('Location: ' . $this->adminBase . '?page=vouchers&message=saved');
        exit;
    }

    public function deleteVoucher()
    {
        $this->requireAdmin();
        $this->data->deleteVoucher((int) ($_GET['id'] ?? 0));
        header('Location: ' . $this->adminBase . '?page=vouchers&message=deleted');
        exit;
    }

    public function adminPromotions()
    {
        $this->requireAdmin();
        $promotions = $this->data->getPromotions();
        $products = $this->data->getProducts();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Khuyen mai san pham';
        $this->render('admin_promotions', compact('promotions', 'products', 'message', 'pageTitle'));
    }

    public function savePromotion()
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->data->savePromotion($_POST);
        }
        header('Location: ' . $this->adminBase . '?page=promotions&message=saved');
        exit;
    }

    public function deletePromotion()
    {
        $this->requireAdmin();
        $this->data->deletePromotion((int) ($_GET['id'] ?? 0));
        header('Location: ' . $this->adminBase . '?page=promotions&message=deleted');
        exit;
    }

    public function adminOrders()
    {
        $this->requireAdmin();
        $orders = $this->data->getOrdersWithItems();
        $message = $_GET['message'] ?? '';
        $pageTitle = 'Quan ly don hang';
        $this->render('admin_orders', compact('orders', 'message', 'pageTitle'));
    }

    public function updateOrder()
    {
        $this->requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->data->updateOrderStatus((int) ($_POST['id'] ?? 0), $_POST['status'] ?? '');
        }
        header('Location: ' . $this->adminBase . '?page=orders&message=status');
        exit;
    }

    public function adminRevenue()
    {
        $this->requireAdmin();
        $stats = $this->data->getRevenueStats();
        $pageTitle = 'Quan ly doanh thu';
        $this->render('admin_revenue', compact('stats', 'pageTitle'));
    }

    public function productForm()
    {
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        $product = $id > 0 ? $this->data->getProductById($id) : null;
        $categories = $this->data->getCategories();
        $pageTitle = $product ? 'Sửa sản phẩm' : 'Thêm sản phẩm';

        $this->render('product_form', compact('product', 'categories', 'pageTitle'));
    }

    public function saveProduct()
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->adminBase . '?page=products');
            exit;
        }

        $_POST['image'] = $this->resolveProductImage($_POST['image'] ?? '', $_POST['existing_image'] ?? '');

        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->data->updateProduct($id, $_POST);
            $message = 'updated';
        } else {
            $this->data->createProduct($_POST);
            $message = 'created';
        }

        header('Location: ' . $this->adminBase . '?page=products&message=' . $message);
        exit;
    }

    public function deleteProduct()
    {
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->data->deleteProduct($id);
            unset($_SESSION['cart'][$id]);
        }

        header('Location: ' . $this->adminBase . '?page=products&message=deleted');
        exit;
    }

    public function deleteUser()
    {
        $this->requireAdmin();

        $id = (int) ($_GET['id'] ?? 0);
        if ($id > 0) {
            $this->data->deleteUser($id);
            if ((int) ($_SESSION['user_id'] ?? 0) === $id) {
                unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
            }
        }

        header('Location: ' . $this->adminBase . '?page=users&message=deleted');
        exit;
    }

    private function isAdmin()
    {
        return !empty($_SESSION['is_admin']);
    }

    private function isUser()
    {
        return !empty($_SESSION['user_id']);
    }

    private function requireAdmin()
    {
        if (!$this->isAdmin()) {
            header('Location: ' . $this->adminBase . '?page=login');
            exit;
        }
    }

    private function getCartItems()
    {
        if ($this->isUser()) {
            $items = [];
            foreach ($this->data->getCartItemsByUser((int) $_SESSION['user_id']) as $item) {
                $items[] = [
                    'product' => $item,
                    'quantity' => (int) $item['quantity'],
                    'subtotal' => (int) $item['price'] * (int) $item['quantity'],
                ];
            }

            return $items;
        }

        $items = [];
        foreach ($_SESSION['cart'] ?? [] as $id => $quantity) {
            $product = $this->data->getProductById((int) $id);
            if (!$product) {
                continue;
            }

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product['price'] * $quantity,
            ];
        }

        return $items;
    }

    private function syncSessionCartToUser($userId)
    {
        foreach ($_SESSION['cart'] ?? [] as $productId => $quantity) {
            if ((int) $quantity > 0) {
                $this->data->addCartItem((int) $userId, (int) $productId, (int) $quantity);
            }
        }

        unset($_SESSION['cart']);
    }

    private function render($view, $params = [])
    {
        extract($params);
        $isAdmin = $this->isAdmin();
        $isUser = $this->isUser();
        $cartCount = $isUser
            ? array_sum(array_column($this->data->getCartItemsByUser((int) $_SESSION['user_id']), 'quantity'))
            : array_sum($_SESSION['cart'] ?? []);
        $currentUserName = $_SESSION['user_name'] ?? '';
        $isAdminArea = $this->isAdminArea;
        $publicBase = $this->publicBase;
        $adminBase = $this->adminBase;

        require __DIR__ . '/../view/layout/header.php';
        require __DIR__ . '/../view/' . $view . '.php';
        require __DIR__ . '/../view/layout/footer.php';
    }

    private function resolveProductImage($postedImage, $existingImage)
    {
        $uploadedImage = $this->uploadProductImage();
        if ($uploadedImage !== '') {
            return $uploadedImage;
        }

        $postedImage = trim($postedImage);
        if ($postedImage !== '') {
            return $postedImage;
        }

        return trim($existingImage);
    }

    private function uploadProductImage()
    {
        if (empty($_FILES['image_file']) || ($_FILES['image_file']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return '';
        }

        if ($_FILES['image_file']['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        $tmpPath = $_FILES['image_file']['tmp_name'];
        $imageInfo = getimagesize($tmpPath);
        if ($imageInfo === false) {
            return '';
        }

        $allowedTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            IMAGETYPE_GIF => 'gif',
        ];

        $imageType = $imageInfo[2] ?? 0;
        if (!isset($allowedTypes[$imageType])) {
            return '';
        }

        $uploadDir = __DIR__ . '/../assets/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $fileName = 'product-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowedTypes[$imageType];
        $targetPath = $uploadDir . '/' . $fileName;

        if (!move_uploaded_file($tmpPath, $targetPath)) {
            return '';
        }

        return 'assets/uploads/' . $fileName;
    }
}
