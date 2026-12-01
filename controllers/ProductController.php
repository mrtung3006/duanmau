<?php
class ProductController {
    public $productModel;
    public $categoryModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function Home() {
        echo "Trang chủ bán quần áo - <a href='index.php?act=admin-list-dm'>Vào trang Admin</a>";
    }

    // Danh sách sản phẩm
    public function index() {
        $listSanPham = $this->productModel->getAll();
        require_once './views/admin/product/list.php';
    }

    // Form thêm sản phẩm
    public function create() {
        $listDanhMuc = $this->categoryModel->getAll();
        require_once './views/admin/product/add.php';
    }

    // Lưu sản phẩm mới
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name  = $_POST['name'];
            $price = $_POST['price'] ?: 0;
            $mota  = $_POST['mota'];
            $iddm  = $_POST['iddm'];

            // Xử lý upload ảnh
            $img = '';
            if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
                $img = time() . '_' . basename($_FILES['img']['name']);
                move_uploaded_file($_FILES['img']['tmp_name'], './uploads/' . $img);
            }

            $this->productModel->insert($name, $price, $img, $mota, $iddm);
            header("Location: index.php?act=admin-list-sp");
            exit();
        }
    }

    // Form sửa sản phẩm
    public function edit() {
        $id = $_GET['id'] ?? 0;
        $sanPham = $this->productModel->getById($id);
        $listDanhMuc = $this->categoryModel->getAll();
        require_once './views/admin/product/edit.php';
    }

    // Cập nhật sản phẩm
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = $_POST['id'];
            $name   = $_POST['name'];
            $price  = $_POST['price'] ?: 0;
            $mota   = $_POST['mota'];
            $iddm   = $_POST['iddm'];
            $oldImg = $_POST['old_img']; // Giữ ảnh cũ nếu không chọn ảnh mới

            $img = $oldImg;
            if (isset($_FILES['img']) && $_FILES['img']['error'] === 0) {
                $img = time() . '_' . basename($_FILES['img']['name']);
                move_uploaded_file($_FILES['img']['tmp_name'], './uploads/' . $img);
            }

            $this->productModel->update($id, $name, $price, $img, $mota, $iddm);
            header("Location: index.php?act=admin-list-sp");
            exit();
        }
    }
}