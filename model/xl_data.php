<?php

require_once __DIR__ . '/database.php';

class StoreData
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->connect();
        $this->ensureSchema();
    }

    public function getCategories()
    {
        $stmt = $this->db->query('SELECT * FROM categories ORDER BY id ASC');
        return $stmt->fetchAll();
    }

    public function getCategoryById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        $category = $stmt->fetch();

        return $category ?: null;
    }

    public function getProducts()
    {
        $sql = 'SELECT products.*, categories.name AS category_name
                FROM products
                LEFT JOIN categories ON categories.id = products.category_id
                ORDER BY products.id DESC';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getFeaturedProducts()
    {
        $sql = 'SELECT products.*, categories.name AS category_name
                FROM products
                LEFT JOIN categories ON categories.id = products.category_id
                WHERE products.featured = 1
                ORDER BY products.id DESC
                LIMIT 8';
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function getProductsByCategory($categoryId, $exceptId = 0)
    {
        $sql = 'SELECT * FROM products
                WHERE category_id = :category_id AND id <> :except_id
                ORDER BY id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':category_id', (int) $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':except_id', (int) $exceptId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getProductById($id)
    {
        $sql = 'SELECT products.*, categories.name AS category_name
                FROM products
                LEFT JOIN categories ON categories.id = products.category_id
                WHERE products.id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();

        return $product ?: null;
    }

    public function getVisibleReviewsByProduct($productId)
    {
        $sql = 'SELECT reviews.*, users.name AS user_name
                FROM reviews
                LEFT JOIN users ON users.id = reviews.user_id
                WHERE reviews.product_id = :product_id AND reviews.status = "visible"
                ORDER BY reviews.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_id', (int) $productId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createReview($userId, $productId, $rating, $comment)
    {
        $sql = 'INSERT INTO reviews (product_id, user_id, rating, comment)
                VALUES (:product_id, :user_id, :rating, :comment)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_id', (int) $productId, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(':rating', max(1, min(5, (int) $rating)), PDO::PARAM_INT);
        $stmt->bindValue(':comment', trim($comment), PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function searchProducts($keyword)
    {
        if ($keyword === '') {
            return $this->getProducts();
        }

        $sql = 'SELECT products.*, categories.name AS category_name
                FROM products
                LEFT JOIN categories ON categories.id = products.category_id
                WHERE products.name LIKE :name_keyword OR products.description LIKE :description_keyword
                ORDER BY products.id DESC';
        $stmt = $this->db->prepare($sql);
        $keywordPattern = '%' . $keyword . '%';
        $stmt->bindValue(':name_keyword', $keywordPattern, PDO::PARAM_STR);
        $stmt->bindValue(':description_keyword', $keywordPattern, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function createProduct($data)
    {
        $sql = 'INSERT INTO products (category_id, name, price, old_price, stock, image, description, featured)
                VALUES (:category_id, :name, :price, :old_price, :stock, :image, :description, :featured)';
        $stmt = $this->db->prepare($sql);
        $this->bindProductParams($stmt, $this->productParams($data));

        return $stmt->execute();
    }

    public function updateProduct($id, $data)
    {
        $params = $this->productParams($data);
        $params['id'] = $id;

        $sql = 'UPDATE products
                SET category_id = :category_id,
                    name = :name,
                    price = :price,
                    old_price = :old_price,
                    stock = :stock,
                    image = :image,
                    description = :description,
                    featured = :featured
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $this->bindProductParams($stmt, $params);
        $stmt->bindValue(':id', (int) $params['id'], PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function deleteProduct($id)
    {
        $stmt = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function getUsers()
    {
        $stmt = $this->db->query('SELECT id, name, email, phone, address, identity_number, gender, status, created_at FROM users ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function getUsersWithCartItems()
    {
        $users = $this->getUsers();
        foreach ($users as &$user) {
            $user['cart_items'] = $this->getCartItemsByUser((int) $user['id']);
            $user['orders'] = $this->getOrdersByUser((int) $user['id']);
            $user['total_spent'] = $this->getCustomerTotalSpent((int) $user['id']);
            $user['tier'] = $this->customerTier((int) $user['total_spent']);
        }
        unset($user);

        return $users;
    }

    public function getUserByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->bindValue(':email', trim($email), PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function getUserById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function updateUserProfile($id, $data)
    {
        $sql = 'UPDATE users
                SET name = :name,
                    email = :email,
                    phone = :phone,
                    address = :address,
                    identity_number = :identity_number,
                    gender = :gender
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':name', trim($data['name'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':email', trim($data['email'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':phone', trim($data['phone'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':address', trim($data['address'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':identity_number', trim($data['identity_number'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':gender', trim($data['gender'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function createUser($data)
    {
        $sql = 'INSERT INTO users (name, email, password)
                VALUES (:name, :email, :password)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':name', trim($data['name'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':email', trim($data['email'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':password', password_hash($data['password'] ?? '', PASSWORD_DEFAULT), PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function toggleUserStatus($id)
    {
        $stmt = $this->db->prepare('UPDATE users SET status = IF(status = "locked", "active", "locked") WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getCustomerTotalSpent($userId)
    {
        $stmt = $this->db->prepare('SELECT COALESCE(SUM(total), 0) FROM orders WHERE user_id = :user_id AND status = "completed"');
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function getCustomerTier($totalSpent)
    {
        return $this->customerTier((int) $totalSpent);
    }

    private function customerTier($totalSpent)
    {
        if ($totalSpent >= 50000000) {
            return 'diamond';
        }
        if ($totalSpent >= 20000000) {
            return 'gold';
        }
        return 'silver';
    }

    public function getEmployees()
    {
        return $this->db->query('SELECT * FROM employees ORDER BY id DESC')->fetchAll();
    }

    public function getEmployeeById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM employees WHERE id = :id LIMIT 1');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    public function saveEmployee($data)
    {
        $id = (int) ($data['id'] ?? 0);
        if ($id > 0) {
            $sql = 'UPDATE employees SET name = :name, email = :email, phone = :phone, role = :role WHERE id = :id';
        } else {
            $sql = 'INSERT INTO employees (name, email, phone, role) VALUES (:name, :email, :phone, :role)';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':name', trim($data['name'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':email', trim($data['email'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':phone', trim($data['phone'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':role', trim($data['role'] ?? ''), PDO::PARAM_STR);
        if ($id > 0) {
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        }
        return $stmt->execute();
    }

    public function toggleEmployeeStatus($id)
    {
        $stmt = $this->db->prepare('UPDATE employees SET status = IF(status = "locked", "active", "locked") WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getReviews()
    {
        $sql = 'SELECT reviews.*, products.name AS product_name, users.name AS user_name
                FROM reviews
                LEFT JOIN products ON products.id = reviews.product_id
                LEFT JOIN users ON users.id = reviews.user_id
                ORDER BY reviews.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function toggleReviewStatus($id)
    {
        $stmt = $this->db->prepare('UPDATE reviews SET status = IF(status = "hidden", "visible", "hidden") WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteReview($id)
    {
        $stmt = $this->db->prepare('DELETE FROM reviews WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getVouchers()
    {
        return $this->db->query('SELECT * FROM vouchers ORDER BY id DESC')->fetchAll();
    }

    public function getVoucherByCode($code)
    {
        $stmt = $this->db->prepare('SELECT * FROM vouchers WHERE code = :code LIMIT 1');
        $stmt->bindValue(':code', strtoupper(trim($code)), PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch() ?: null;
    }

    private function voucherDiscount($voucher, $subtotal)
    {
        if (!$voucher || ($voucher['status'] ?? '') !== 'active' || (int) $voucher['quantity'] <= 0 || strtotime($voucher['expires_at']) < strtotime(date('Y-m-d'))) {
            return 0;
        }

        if ($voucher['discount_type'] === 'percent') {
            return min($subtotal, (int) floor($subtotal * ((int) $voucher['discount_value'] / 100)));
        }

        return min($subtotal, (int) $voucher['discount_value']);
    }

    public function saveVoucher($data)
    {
        $sql = 'INSERT INTO vouchers (code, discount_type, discount_value, quantity, expires_at, status)
                VALUES (:code, :discount_type, :discount_value, :quantity, :expires_at, :status)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':code', strtoupper(trim($data['code'] ?? '')), PDO::PARAM_STR);
        $stmt->bindValue(':discount_type', trim($data['discount_type'] ?? 'percent'), PDO::PARAM_STR);
        $stmt->bindValue(':discount_value', (int) ($data['discount_value'] ?? 0), PDO::PARAM_INT);
        $stmt->bindValue(':quantity', max(0, (int) ($data['quantity'] ?? 0)), PDO::PARAM_INT);
        $stmt->bindValue(':expires_at', trim($data['expires_at'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':status', trim($data['status'] ?? 'active'), PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function deleteVoucher($id)
    {
        $stmt = $this->db->prepare('DELETE FROM vouchers WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getPromotions()
    {
        $sql = 'SELECT product_promotions.*, products.name AS product_name, products.price AS product_price
                FROM product_promotions
                INNER JOIN products ON products.id = product_promotions.product_id
                ORDER BY product_promotions.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    public function savePromotion($data)
    {
        $sql = 'INSERT INTO product_promotions (product_id, title, sale_price, start_at, end_at, status)
                VALUES (:product_id, :title, :sale_price, :start_at, :end_at, :status)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':product_id', (int) ($data['product_id'] ?? 0), PDO::PARAM_INT);
        $stmt->bindValue(':title', trim($data['title'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':sale_price', max(0, (int) ($data['sale_price'] ?? 0)), PDO::PARAM_INT);
        $stmt->bindValue(':start_at', trim($data['start_at'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':end_at', trim($data['end_at'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':status', trim($data['status'] ?? 'active'), PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function deletePromotion($id)
    {
        $stmt = $this->db->prepare('DELETE FROM product_promotions WHERE id = :id');
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getOrdersWithItems()
    {
        $sql = 'SELECT orders.*, users.name AS user_name, users.email AS user_email
                FROM orders
                LEFT JOIN users ON users.id = orders.user_id
                ORDER BY orders.id DESC';
        $orders = $this->db->query($sql)->fetchAll();
        $itemStmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = :order_id ORDER BY id ASC');
        foreach ($orders as &$order) {
            $itemStmt->bindValue(':order_id', (int) $order['id'], PDO::PARAM_INT);
            $itemStmt->execute();
            $order['items'] = $itemStmt->fetchAll();
        }
        unset($order);
        return $orders;
    }

    public function updateOrderStatus($id, $status)
    {
        $allowed = ['pending', 'confirmed', 'shipping', 'delivered', 'completed'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        $stmt = $this->db->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', (int) $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getRevenueStats()
    {
        return [
            'day' => $this->sumRevenue('DATE(created_at) = CURDATE()'),
            'month' => $this->sumRevenue('YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())'),
            'year' => $this->sumRevenue('YEAR(created_at) = YEAR(CURDATE())'),
            'top_products' => $this->productSales('DESC'),
            'slow_products' => $this->productSales('ASC'),
        ];
    }

    private function sumRevenue($where)
    {
        $stmt = $this->db->query('SELECT COALESCE(SUM(total), 0) FROM orders WHERE status = "completed" AND ' . $where);
        return (int) $stmt->fetchColumn();
    }

    private function productSales($direction)
    {
        $direction = $direction === 'ASC' ? 'ASC' : 'DESC';
        $sql = 'SELECT product_name, SUM(quantity) AS sold, SUM(price * quantity) AS revenue
                FROM order_items
                GROUP BY product_name
                ORDER BY sold ' . $direction . '
                LIMIT 5';
        return $this->db->query($sql)->fetchAll();
    }

    public function getCartItemsByUser($userId)
    {
        $sql = 'SELECT cart_items.quantity,
                       products.id,
                       products.name,
                       products.price,
                       products.stock,
                       products.image
                FROM cart_items
                INNER JOIN products ON products.id = cart_items.product_id
                WHERE cart_items.user_id = :user_id
                ORDER BY cart_items.id DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function addCartItem($userId, $productId, $quantity = 1)
    {
        $sql = 'INSERT INTO cart_items (user_id, product_id, quantity)
                VALUES (:user_id, :product_id, :quantity)
                ON DUPLICATE KEY UPDATE quantity = quantity + VALUES(quantity)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(':product_id', (int) $productId, PDO::PARAM_INT);
        $stmt->bindValue(':quantity', (int) $quantity, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function removeCartItem($userId, $productId)
    {
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(':product_id', (int) $productId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function updateCartItemQuantity($userId, $productId, $quantity)
    {
        $quantity = (int) $quantity;
        if ($quantity <= 0) {
            return $this->removeCartItem($userId, $productId);
        }

        $stmt = $this->db->prepare('UPDATE cart_items SET quantity = :quantity WHERE user_id = :user_id AND product_id = :product_id');
        $stmt->bindValue(':quantity', $quantity, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->bindValue(':product_id', (int) $productId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function clearCart($userId)
    {
        $stmt = $this->db->prepare('DELETE FROM cart_items WHERE user_id = :user_id');
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function createOrderFromCart($userId, $receiverName, $address, $phone, $voucherCode = '')
    {
        $cartItems = $this->getCartItemsByUser($userId);
        if (empty($cartItems)) {
            return ['success' => false, 'error' => 'empty'];
        }

        foreach ($cartItems as $item) {
            if ((int) $item['stock'] < (int) $item['quantity']) {
                return ['success' => false, 'error' => 'stock'];
            }
        }

        try {
            $this->db->beginTransaction();
            $total = 0;
            foreach ($cartItems as $item) {
                $total += (int) $item['price'] * (int) $item['quantity'];
            }

            $voucher = $voucherCode !== '' ? $this->getVoucherByCode($voucherCode) : null;
            if ($voucherCode !== '' && !$voucher) {
                return ['success' => false, 'error' => 'voucher'];
            }
            $discount = $this->voucherDiscount($voucher, $total);
            if ($voucherCode !== '' && $discount <= 0) {
                return ['success' => false, 'error' => 'voucher'];
            }
            $finalTotal = max(0, $total - $discount);

            $orderSql = 'INSERT INTO orders (user_id, receiver_name, address, phone, total, voucher_code, discount_amount)
                         VALUES (:user_id, :receiver_name, :address, :phone, :total, :voucher_code, :discount_amount)';
            $orderStmt = $this->db->prepare($orderSql);
            $orderStmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
            $orderStmt->bindValue(':receiver_name', trim($receiverName), PDO::PARAM_STR);
            $orderStmt->bindValue(':address', trim($address), PDO::PARAM_STR);
            $orderStmt->bindValue(':phone', trim($phone), PDO::PARAM_STR);
            $orderStmt->bindValue(':total', (int) $finalTotal, PDO::PARAM_INT);
            $orderStmt->bindValue(':voucher_code', $voucher ? $voucher['code'] : '', PDO::PARAM_STR);
            $orderStmt->bindValue(':discount_amount', (int) $discount, PDO::PARAM_INT);
            $orderStmt->execute();
            $orderId = (int) $this->db->lastInsertId();

            $itemSql = 'INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                        VALUES (:order_id, :product_id, :product_name, :price, :quantity)';
            $itemStmt = $this->db->prepare($itemSql);
            $stockStmt = $this->db->prepare('UPDATE products SET stock = stock - :quantity WHERE id = :id AND stock >= :quantity');

            foreach ($cartItems as $item) {
                $quantity = (int) $item['quantity'];
                $itemStmt->bindValue(':order_id', $orderId, PDO::PARAM_INT);
                $itemStmt->bindValue(':product_id', (int) $item['id'], PDO::PARAM_INT);
                $itemStmt->bindValue(':product_name', $item['name'], PDO::PARAM_STR);
                $itemStmt->bindValue(':price', (int) $item['price'], PDO::PARAM_INT);
                $itemStmt->bindValue(':quantity', $quantity, PDO::PARAM_INT);
                $itemStmt->execute();

                $stockStmt->bindValue(':quantity', $quantity, PDO::PARAM_INT);
                $stockStmt->bindValue(':id', (int) $item['id'], PDO::PARAM_INT);
                $stockStmt->execute();
                if ($stockStmt->rowCount() === 0) {
                    $this->db->rollBack();
                    return ['success' => false, 'error' => 'stock'];
                }
            }

            $this->clearCart($userId);
            if ($voucher) {
                $this->db->prepare('UPDATE vouchers SET quantity = GREATEST(quantity - 1, 0) WHERE id = ' . (int) $voucher['id'])->execute();
            }
            $this->db->commit();

            return ['success' => true, 'order_id' => $orderId];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function createOrderForProduct($userId, $productId, $receiverName, $address, $phone, $voucherCode = '')
    {
        $product = $this->getProductById($productId);
        if (!$product) {
            return ['success' => false, 'error' => 'missing'];
        }

        if ((int) ($product['stock'] ?? 0) < 1) {
            return ['success' => false, 'error' => 'stock'];
        }

        try {
            $this->db->beginTransaction();

            $voucher = $voucherCode !== '' ? $this->getVoucherByCode($voucherCode) : null;
            if ($voucherCode !== '' && !$voucher) {
                return ['success' => false, 'error' => 'voucher'];
            }
            $discount = $this->voucherDiscount($voucher, (int) $product['price']);
            if ($voucherCode !== '' && $discount <= 0) {
                return ['success' => false, 'error' => 'voucher'];
            }
            $finalTotal = max(0, (int) $product['price'] - $discount);

            $orderSql = 'INSERT INTO orders (user_id, receiver_name, address, phone, total, voucher_code, discount_amount)
                         VALUES (:user_id, :receiver_name, :address, :phone, :total, :voucher_code, :discount_amount)';
            $orderStmt = $this->db->prepare($orderSql);
            $orderStmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
            $orderStmt->bindValue(':receiver_name', trim($receiverName), PDO::PARAM_STR);
            $orderStmt->bindValue(':address', trim($address), PDO::PARAM_STR);
            $orderStmt->bindValue(':phone', trim($phone), PDO::PARAM_STR);
            $orderStmt->bindValue(':total', (int) $finalTotal, PDO::PARAM_INT);
            $orderStmt->bindValue(':voucher_code', $voucher ? $voucher['code'] : '', PDO::PARAM_STR);
            $orderStmt->bindValue(':discount_amount', (int) $discount, PDO::PARAM_INT);
            $orderStmt->execute();
            $orderId = (int) $this->db->lastInsertId();

            $itemSql = 'INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                        VALUES (:order_id, :product_id, :product_name, :price, 1)';
            $itemStmt = $this->db->prepare($itemSql);
            $itemStmt->bindValue(':order_id', $orderId, PDO::PARAM_INT);
            $itemStmt->bindValue(':product_id', (int) $product['id'], PDO::PARAM_INT);
            $itemStmt->bindValue(':product_name', $product['name'], PDO::PARAM_STR);
            $itemStmt->bindValue(':price', (int) $product['price'], PDO::PARAM_INT);
            $itemStmt->execute();

            $stockStmt = $this->db->prepare('UPDATE products SET stock = stock - 1 WHERE id = :id AND stock >= 1');
            $stockStmt->bindValue(':id', (int) $product['id'], PDO::PARAM_INT);
            $stockStmt->execute();
            if ($stockStmt->rowCount() === 0) {
                $this->db->rollBack();
                return ['success' => false, 'error' => 'stock'];
            }
            if ($voucher) {
                $this->db->prepare('UPDATE vouchers SET quantity = GREATEST(quantity - 1, 0) WHERE id = ' . (int) $voucher['id'])->execute();
            }

            $this->db->commit();

            return ['success' => true, 'order_id' => $orderId];
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function getOrdersByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT * FROM orders WHERE user_id = :user_id ORDER BY id DESC');
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->execute();
        $orders = $stmt->fetchAll();

        $itemStmt = $this->db->prepare('SELECT * FROM order_items WHERE order_id = :order_id ORDER BY id ASC');
        foreach ($orders as &$order) {
            $itemStmt->bindValue(':order_id', (int) $order['id'], PDO::PARAM_INT);
            $itemStmt->execute();
            $order['items'] = $itemStmt->fetchAll();
        }
        unset($order);

        return $orders;
    }

    public function cancelOrderByUser($userId, $orderId)
    {
        try {
            $this->db->beginTransaction();

            $orderStmt = $this->db->prepare('SELECT * FROM orders WHERE id = :id AND user_id = :user_id AND status IN ("pending", "confirmed") FOR UPDATE');
            $orderStmt->bindValue(':id', (int) $orderId, PDO::PARAM_INT);
            $orderStmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
            $orderStmt->execute();
            $order = $orderStmt->fetch();

            if (!$order) {
                $this->db->rollBack();
                return false;
            }

            $itemsStmt = $this->db->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = :order_id AND product_id IS NOT NULL');
            $itemsStmt->bindValue(':order_id', (int) $orderId, PDO::PARAM_INT);
            $itemsStmt->execute();
            $stockStmt = $this->db->prepare('UPDATE products SET stock = stock + :quantity WHERE id = :id');
            foreach ($itemsStmt->fetchAll() as $item) {
                $stockStmt->bindValue(':quantity', (int) $item['quantity'], PDO::PARAM_INT);
                $stockStmt->bindValue(':id', (int) $item['product_id'], PDO::PARAM_INT);
                $stockStmt->execute();
            }

            if (!empty($order['voucher_code'])) {
                $voucherStmt = $this->db->prepare('UPDATE vouchers SET quantity = quantity + 1 WHERE code = :code');
                $voucherStmt->bindValue(':code', $order['voucher_code'], PDO::PARAM_STR);
                $voucherStmt->execute();
            }

            $updateStmt = $this->db->prepare('UPDATE orders SET status = "cancelled" WHERE id = :id');
            $updateStmt->bindValue(':id', (int) $orderId, PDO::PARAM_INT);
            $updateStmt->execute();
            $this->db->commit();

            return true;
        } catch (Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function getMessagesByUser($userId)
    {
        $stmt = $this->db->prepare('SELECT * FROM user_messages WHERE user_id IS NULL OR user_id = :user_id ORDER BY id DESC');
        $stmt->bindValue(':user_id', (int) $userId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function bindProductParams(PDOStatement $stmt, array $params)
    {
        $stmt->bindValue(':category_id', (int) $params['category_id'], PDO::PARAM_INT);
        $stmt->bindValue(':name', $params['name'], PDO::PARAM_STR);
        $stmt->bindValue(':price', (int) $params['price'], PDO::PARAM_INT);
        $stmt->bindValue(':old_price', (int) $params['old_price'], PDO::PARAM_INT);
        $stmt->bindValue(':stock', (int) $params['stock'], PDO::PARAM_INT);
        $stmt->bindValue(':image', $params['image'], PDO::PARAM_STR);
        $stmt->bindValue(':description', $params['description'], PDO::PARAM_STR);
        $stmt->bindValue(':featured', (int) $params['featured'], PDO::PARAM_INT);
    }

    private function productParams($data)
    {
        return [
            'category_id' => (int) ($data['category_id'] ?? 0),
            'name' => trim($data['name'] ?? ''),
            'price' => (int) ($data['price'] ?? 0),
            'old_price' => (int) ($data['old_price'] ?? 0),
            'stock' => max(0, (int) ($data['stock'] ?? 0)),
            'image' => trim($data['image'] ?? ''),
            'description' => trim($data['description'] ?? ''),
            'featured' => isset($data['featured']) ? 1 : 0,
        ];
    }

    private function ensureSchema()
    {
        $this->ensureProductStockColumn();

        $this->db->exec('CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            phone VARCHAR(30) NULL,
            address VARCHAR(255) NULL,
            identity_number VARCHAR(30) NULL,
            gender VARCHAR(20) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->ensureUserProfileColumns();

        $this->db->exec('CREATE TABLE IF NOT EXISTS cart_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_user_product (user_id, product_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->db->exec('CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            receiver_name VARCHAR(120) NOT NULL,
            address VARCHAR(255) NOT NULL,
            phone VARCHAR(30) NOT NULL,
            total INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
        $this->ensureOrdersReceiverColumn();

        $this->db->exec('CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT NOT NULL,
            product_id INT NULL,
            product_name VARCHAR(160) NOT NULL,
            price INT NOT NULL,
            quantity INT NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->ensureAdminFeatureSchema();
    }

    private function ensureProductStockColumn()
    {
        $sql = 'SELECT COUNT(*) AS total
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = "products"
                    AND COLUMN_NAME = "stock"';
        $exists = (int) $this->db->query($sql)->fetchColumn();

        if ($exists === 0) {
            $this->db->exec('ALTER TABLE products ADD stock INT NOT NULL DEFAULT 10 AFTER old_price');
        }
    }

    private function ensureOrdersReceiverColumn()
    {
        $sql = 'SELECT COUNT(*) AS total
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = "orders"
                    AND COLUMN_NAME = "receiver_name"';
        $exists = (int) $this->db->query($sql)->fetchColumn();

        if ($exists === 0) {
            $this->db->exec('ALTER TABLE orders ADD receiver_name VARCHAR(120) NOT NULL DEFAULT "" AFTER user_id');
        }
    }

    private function ensureUserProfileColumns()
    {
        $columns = [
            'phone' => 'ALTER TABLE users ADD phone VARCHAR(30) NULL AFTER password',
            'address' => 'ALTER TABLE users ADD address VARCHAR(255) NULL AFTER phone',
            'identity_number' => 'ALTER TABLE users ADD identity_number VARCHAR(30) NULL AFTER address',
            'gender' => 'ALTER TABLE users ADD gender VARCHAR(20) NULL AFTER identity_number',
            'status' => 'ALTER TABLE users ADD status VARCHAR(20) NOT NULL DEFAULT "active" AFTER gender',
        ];

        foreach ($columns as $column => $alterSql) {
            $sql = 'SELECT COUNT(*) AS total
                    FROM INFORMATION_SCHEMA.COLUMNS
                    WHERE TABLE_SCHEMA = DATABASE()
                        AND TABLE_NAME = "users"
                        AND COLUMN_NAME = :column';
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':column', $column, PDO::PARAM_STR);
            $stmt->execute();
            $exists = (int) $stmt->fetchColumn();

            if ($exists === 0) {
                $this->db->exec($alterSql);
            }
        }
    }

    private function ensureAdminFeatureSchema()
    {
        $this->ensureColumn('orders', 'status', 'ALTER TABLE orders ADD status VARCHAR(20) NOT NULL DEFAULT "pending" AFTER total');
        $this->ensureColumn('orders', 'voucher_code', 'ALTER TABLE orders ADD voucher_code VARCHAR(60) NULL AFTER total');
        $this->ensureColumn('orders', 'discount_amount', 'ALTER TABLE orders ADD discount_amount INT NOT NULL DEFAULT 0 AFTER voucher_code');

        $this->db->exec('CREATE TABLE IF NOT EXISTS employees (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL,
            phone VARCHAR(30) NULL,
            role VARCHAR(80) NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT "active",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->db->exec('CREATE TABLE IF NOT EXISTS reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NULL,
            user_id INT NULL,
            rating TINYINT NOT NULL DEFAULT 5,
            comment TEXT,
            status VARCHAR(20) NOT NULL DEFAULT "visible",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->db->exec('CREATE TABLE IF NOT EXISTS vouchers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(60) NOT NULL UNIQUE,
            discount_type VARCHAR(20) NOT NULL DEFAULT "percent",
            discount_value INT NOT NULL DEFAULT 0,
            quantity INT NOT NULL DEFAULT 0,
            expires_at DATE NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT "active",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->db->exec('CREATE TABLE IF NOT EXISTS product_promotions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            product_id INT NOT NULL,
            title VARCHAR(160) NOT NULL,
            sale_price INT NOT NULL DEFAULT 0,
            start_at DATE NOT NULL,
            end_at DATE NOT NULL,
            status VARCHAR(20) NOT NULL DEFAULT "active",
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');

        $this->db->exec('CREATE TABLE IF NOT EXISTS user_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NULL,
            subject VARCHAR(160) NOT NULL,
            body TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');
    }

    private function ensureColumn($table, $column, $alterSql)
    {
        $sql = 'SELECT COUNT(*) AS total
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = :table
                    AND COLUMN_NAME = :column';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':table', $table, PDO::PARAM_STR);
        $stmt->bindValue(':column', $column, PDO::PARAM_STR);
        $stmt->execute();
        if ((int) $stmt->fetchColumn() === 0) {
            $this->db->exec($alterSql);
        }
    }
}
