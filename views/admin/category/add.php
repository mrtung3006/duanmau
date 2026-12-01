<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Danh mục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3>Thêm Danh mục mới</h3>
    <form action="index.php?act=admin-store-dm" method="POST" class="mt-3" style="max-width: 500px;">
        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" placeholder="VD: Áo thun, Quần Jeans..." required>
        </div>
        <button type="submit" class="btn btn-success">Lưu danh mục</button>
        <a href="index.php?act=admin-list-dm" class="btn btn-secondary">Quay lại</a>
    </form>
</body>
</html>