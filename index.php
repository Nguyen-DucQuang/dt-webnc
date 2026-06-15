<?php
session_start();

require_once __DIR__ . '/controller/controller.php';

$page = $_GET['page'] ?? 'home';

try {
    $controller = new StoreController();

    switch ($page) {
        case 'products':
            $controller->products();
            break;
        case 'about':
            $controller->about();
            break;
        case 'terms':
            $controller->terms();
            break;
        case 'login':
            $controller->userLoginForm();
            break;
        case 'register':
            $controller->userRegisterForm();
            break;
        case 'logout':
            $controller->userLogout();
            break;
        case 'category':
            $controller->category();
            break;
        case 'detail':
            $controller->detail();
            break;
        case 'review-submit':
            $controller->submitReview();
            break;
        case 'cart':
            $controller->cart();
            break;
        case 'account':
            $controller->account();
            break;
        case 'account-update':
            $controller->accountUpdate();
            break;
        case 'add-cart':
            $controller->addCart();
            break;
        case 'remove-cart':
            $controller->removeCart();
            break;
        case 'update-cart':
            $controller->updateCartQuantity();
            break;
        case 'checkout':
            $controller->checkout();
            break;
        case 'order-cancel':
            $controller->cancelOrder();
            break;
        case 'buy-now':
            $controller->buyNowForm();
            break;
        case 'buy-now-submit':
            $controller->buyNowSubmit();
            break;
        case 'home':
        default:
            $controller->home();
            break;
    }
} catch (PDOException $e) {
    $errorMessage = $e->getMessage();
    require __DIR__ . '/view/db_error.php';
}
