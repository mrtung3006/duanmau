<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 
class ProductModel 
{
    public $conn;
    public function __construct()
    {
        $this->conn = connectDB();
    }

    // Viết truy vấn danh sách sản phẩm 
    public function getAll() {
        $sql = "SELECT sp.*, dm.name AS ten_danhmuc 
                FROM sanpham sp 
                INNER JOIN danhmuc dm ON sp.iddm = dm.id 
                ORDER BY sp.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy 1 sản phẩm theo ID
    public function getById($id) {
        $sql = "SELECT * FROM sanpham WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm sản phẩm mới
    public function insert($name, $price, $img, $mota, $iddm) {
        $sql = "INSERT INTO sanpham (name, price, img, mota, luotxem, iddm) 
                VALUES (:name, :price, :img, :mota, 0, :iddm)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name'  => $name,
            ':price' => $price,
            ':img'   => $img,
            ':mota'  => $mota,
            ':iddm'  => $iddm
        ]);
    }

    // Cập nhật sản phẩm
    public function update($id, $name, $price, $img, $mota, $iddm) {
        $sql = "UPDATE sanpham 
                SET name = :name, price = :price, img = :img, mota = :mota, iddm = :iddm 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':name'  => $name,
            ':price' => $price,
            ':img'   => $img,
            ':mota'  => $mota,
            ':iddm'  => $iddm,
            ':id'    => $id
        ]);
    }
}
