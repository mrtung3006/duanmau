<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Danh mục</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3>Cập nhật Danh mục</h3>
    <form action="index.php?act=admin-update-dm" method="POST" class="mt-3" style="max-width: 500px;">
        <input type="hidden" name="id" value="<?= $danhMuc['id'] ?>">
        <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($danhMuc['name']) ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?act=admin-list-dm" class="btn btn-secondary">Quay lại</a>
    </form>
</body>
</html>