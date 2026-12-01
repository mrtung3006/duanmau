<?php
class CategoryModel {
    public $conn;

    public function __construct() {
        $this->conn = connectDB();
    }

    // Lấy toàn bộ danh mục
    public function getAll() {
        $sql = "SELECT * FROM danhmuc ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy 1 danh mục theo ID
    public function getById($id) {
        $sql = "SELECT * FROM danhmuc WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm danh mục mới
    public function insert($name) {
        $sql = "INSERT INTO danhmuc (name) VALUES (:name)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':name' => $name]);
    }

    // Cập nhật danh mục
    public function update($id, $name) {
        $sql = "UPDATE danhmuc SET name = :name WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':id'   => $id
        ]);
    }
}