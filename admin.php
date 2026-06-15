<?php
session_start();

require_once __DIR__ . '/controller/controller.php';

$page = $_GET['page'] ?? 'login';

try {
    $controller = new StoreController(true, 'index.php', 'admin.php');

    switch ($page) {
        case 'login':
            $controller->loginForm();
            break;
        case 'login-submit':
            $controller->login();
            break;
        case 'logout':
            $controller->logout();
            break;
        case 'products':
            $controller->adminProducts();
            break;
        case 'users':
            $controller->adminUsers();
            break;
        case 'user-toggle':
            $controller->toggleUser();
            break;
        case 'user-delete':
            $controller->deleteUser();
            break;
        case 'employees':
            $controller->adminEmployees();
            break;
        case 'employee-create':
        case 'employee-edit':
            $controller->employeeForm();
            break;
        case 'employee-save':
            $controller->saveEmployee();
            break;
        case 'employee-toggle':
            $controller->toggleEmployee();
            break;
        case 'reviews':
            $controller->adminReviews();
            break;
        case 'review-toggle':
            $controller->toggleReview();
            break;
        case 'review-delete':
            $controller->deleteReview();
            break;
        case 'vouchers':
            $controller->adminVouchers();
            break;
        case 'voucher-save':
            $controller->saveVoucher();
            break;
        case 'voucher-delete':
            $controller->deleteVoucher();
            break;
        case 'promotions':
            $controller->adminPromotions();
            break;
        case 'promotion-save':
            $controller->savePromotion();
            break;
        case 'promotion-delete':
            $controller->deletePromotion();
            break;
        case 'orders':
            $controller->adminOrders();
            break;
        case 'order-update':
            $controller->updateOrder();
            break;
        case 'revenue':
            $controller->adminRevenue();
            break;
        case 'product-create':
        case 'product-edit':
            $controller->productForm();
            break;
        case 'product-save':
            $controller->saveProduct();
            break;
        case 'product-delete':
            $controller->deleteProduct();
            break;
        default:
            header('Location: admin.php?page=products');
            exit;
    }
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    require __DIR__ . '/view/db_error.php';
}
