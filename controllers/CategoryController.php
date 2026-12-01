<?php
class CategoryController {
    public $categoryModel;

    public function __construct() {
        $this->categoryModel = new CategoryModel();
    }

    // Hiển thị danh sách
    public function index() {
        $listDanhMuc = $this->categoryModel->getAll();
        require_once './views/admin/category/list.php';
    }

    // Hiển thị form thêm
    public function create() {
        require_once './views/admin/category/add.php';
    }

    // Xử lý lưu thêm mới
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name']);
            if (!empty($name)) {
                $this->categoryModel->insert($name);
            }
            header("Location: index.php?act=admin-list-dm");
            exit();
        }
    }

    // Hiển thị form sửa
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $danhMuc = $this->categoryModel->getById($id);
        require_once './views/admin/category/edit.php';
    }

    // Xử lý cập nhật
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $name = trim($_POST['name']);
            if (!empty($name)) {
                $this->categoryModel->update($id, $name);
            }
            header("Location: index.php?act=admin-list-dm");
            exit();
        }
    }
}