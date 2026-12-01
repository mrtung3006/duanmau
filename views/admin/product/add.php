<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3>Thêm Sản phẩm mới</h3>
    <form action="index.php?act=admin-store-sp" method="POST" enctype="multipart/form-data" class="mt-3" style="max-width: 600px;">
        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="iddm" class="form-select" required>
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($listDanhMuc as $dm): ?>
                    <option value="<?= $dm['id'] ?>"><?= htmlspecialchars($dm['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Giá bán</label>
            <input type="number" name="price" class="form-control" step="1000" value="0">
        </div>
        <div class="mb-3">
            <label class="form-label">Hình ảnh</label>
            <input type="file" name="img" class="form-control" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="mota" class="form-control" rows="4"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Lưu sản phẩm</button>
        <a href="index.php?act=admin-list-sp" class="btn btn-secondary">Quay lại</a>
    </form>
</body>
</html>