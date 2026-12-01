<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Danh mục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <nav class="mb-4">
        <a href="index.php?act=admin-list-dm" class="btn btn-outline-dark">Quản lý Danh mục</a>
        <a href="index.php?act=admin-list-sp" class="btn btn-dark">Quản lý Sản phẩm</a>
        <a href="index.php?act=admin-list-tk" class="btn btn-outline-dark">Quản lý Tài khoản</a>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Danh sách Danh mục quần áo</h3>
        <a href="index.php?act=admin-add-dm" class="btn btn-primary">+ Thêm danh mục</a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th width="10%">ID</th>
                <th>Tên danh mục</th>
                <th width="15%">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listDanhMuc as $dm): ?>
            <tr>
                <td><?= $dm['id'] ?></td>
                <td><?= htmlspecialchars($dm['name']) ?></td>
                <td>
                    <a href="index.php?act=admin-edit-dm&id=<?= $dm['id'] ?>" class="btn btn-warning btn-sm">Sửa</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>