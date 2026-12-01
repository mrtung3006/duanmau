<?php
class AccountModel {
    public $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    // Lấy danh sách tài khoản (không lấy cột pass để an toàn hơn)
    public function getAll() {
        $sql = "SELECT id, user, email, address, tel, role, status 
                FROM taikhoan 
                ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin 1 tài khoản theo ID
    public function getById($id) {
        $sql = "SELECT id, user, email, address, tel, role, status 
                FROM taikhoan 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Khóa tài khoản (chỉ áp dụng cho tài khoản không phải Admin: role != 1)
    public function lockAccount($id) {
        $sql = "UPDATE taikhoan 
                SET status = 0 
                WHERE id = :id AND role != 1";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}