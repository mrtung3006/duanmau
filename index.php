<?php 
// Require file Common
require_once './commons/env.php';
require_once './commons/function.php';

// Require toàn bộ file Controllers
require_once './controllers/ProductController.php';
require_once './controllers/CategoryController.php';
require_once './controllers/AccountController.php';

// Require toàn bộ file Models
require_once './models/ProductModel.php';
require_once './models/CategoryModel.php';
require_once './models/AccountModel.php';

// Route
$act = $_GET['act'] ?? '/';

match ($act) {
    // Trang chủ
    '/' => (new ProductController())->Home(),

    // --- QUẢN LÝ DANH MỤC (ADMIN) ---
    'admin-list-dm'   => (new CategoryController())->index(),
    'admin-add-dm'    => (new CategoryController())->create(),
    'admin-store-dm'  => (new CategoryController())->store(),
    'admin-edit-dm'   => (new CategoryController())->edit(),
    'admin-update-dm' => (new CategoryController())->update(),

    // --- QUẢN LÝ SẢN PHẨM (ADMIN) ---
    'admin-list-sp'   => (new ProductController())->index(),
    'admin-add-sp'    => (new ProductController())->create(),
    'admin-store-sp'  => (new ProductController())->store(),
    'admin-edit-sp'   => (new ProductController())->edit(),
    'admin-update-sp' => (new ProductController())->update(),

    // --- QUẢN LÝ TÀI KHOẢN (ADMIN) ---
    'admin-list-tk'   => (new AccountController())->index(),
    'admin-lock-tk'   => (new AccountController())->lock(),

    default => (new ProductController())->Home(),
};