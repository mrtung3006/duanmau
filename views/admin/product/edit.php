<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h3>Cập nhật Sản phẩm</h3>
    <form action="index.php?act=admin-update-sp" method="POST" enctype="multipart/form-data" class="mt-3" style="max-width: 600px;">
        <input type="hidden" name="id" value="<?= $sanPham['id'] ?>">
        <input type="hidden" name="old_img" value="<?= $sanPham['img'] ?>">

        <div class="mb-3">
            <label class="form-label">Danh mục</label>
            <select name="iddm" class="form-select" required>
                <?php foreach ($listDanhMuc as $dm): ?>
                    <option value="<?= $dm['id'] ?>" <?= ($dm['id'] == $sanPham['iddm']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($dm['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($sanPham['name']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Giá bán</label>
            <input type="number" name="price" class="form-control" step="1000" value="<?= $sanPham['price'] ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Hình ảnh (Để trống nếu giữ ảnh cũ)</label>
            <input type="file" name="img" class="form-control" accept="image/*">
            <?php if (!empty($sanPham['img'])): ?>
                <div class="mt-2">
                    <img src="./uploads/<?= $sanPham['img'] ?>" width="100">
                </div>
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea name="mota" class="form-control" rows="4"><?= htmlspecialchars($sanPham['mota']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?act=admin-list-sp" class="btn btn-secondary">Quay lại</a>
    </form>
</body>
</html>