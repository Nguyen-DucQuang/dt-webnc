<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'webbanhang';

try {
    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $sql = file_get_contents(__DIR__ . '/database.sql');
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }

    echo '<h1>Khởi tạo dữ liệu thành công</h1>';
    echo '<p>Hệ thống <strong>' . htmlspecialchars($database) . '</strong> đã sẵn sàng sử dụng.</p>';
    echo '<p><a href="index.php">Vào website</a> | <a href="admin.php">Quản lý sản phẩm</a></p>';
} catch (PDOException $e) {
    echo '<h1>Không khởi tạo được dữ liệu</h1>';
    echo '<p>Vui lòng kiểm tra lại cấu hình máy chủ cơ sở dữ liệu.</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
