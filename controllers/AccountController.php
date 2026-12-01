<?php
class AccountController {
    public $accountModel;

    public function __construct() {
        $this->accountModel = new AccountModel();
    }

    // Xem danh sách tài khoản
    public function index() {
        $listTaiKhoan = $this->accountModel->getAll();
        require_once './views/admin/account/list.php';
    }

    // Khóa tài khoản (chặn tuyệt đối tài khoản có role == 1)
    public function lock() {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $account = $this->accountModel->getById($id);

            // Chỉ khóa nếu tài khoản tồn tại và không phải Admin (role != 1)
            if ($account && (int)$account['role'] !== 1) {
                $this->accountModel->lockAccount($id);
            }
        }

        header("Location: " . BASE_URL . "?act=admin-list-tk");
        exit();
    }
}