<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <nav class="mb-4">
        <a href="index.php?act=admin-list-dm" class="btn btn-dark">Quản lý Danh mục</a>
        <a href="index.php?act=admin-list-sp" class="btn btn-outline-dark">Quản lý Sản phẩm</a>
        <a href="index.php?act=admin-list-tk" class="btn btn-outline-dark">Quản lý Tài khoản</a>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Danh sách Sản phẩm</h3>
        <a href="index.php?act=admin-add-sp" class="btn btn-primary">+ Thêm sản phẩm</a>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Hình ảnh</th>
                <th>Tên sản phẩm</th>
                <th>Giá (VNĐ)</th>
                <th>Danh mục</th>
                <th>Lượt xem</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listSanPham as $sp): ?>
            <tr>
                <td><?= $sp['id'] ?></td>
                <td>
                    <?php if (!empty($sp['img'])): ?>
                        <img src="./uploads/<?= $sp['img'] ?>" width="60" height="60" style="object-fit: cover;">
                    <?php else: ?>
                        <span class="text-muted">Chưa có ảnh</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($sp['name']) ?></td>
                <td><?= number_format($sp['price'], 0, ',', '.') ?> đ</td>
                <td><?= htmlspecialchars($sp['ten_danhmuc']) ?></td>
                <td><?= $sp['luotxem'] ?></td>
                <td>
                    <a href="index.php?act=admin-edit-sp&id=<?= $sp['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>