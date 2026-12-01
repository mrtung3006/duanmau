<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Tài khoản</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <nav class="mb-4">
        <a href="index.php?act=admin-list-dm" class="btn btn-outline-dark">Quản lý Danh mục</a>
        <a href="index.php?act=admin-list-sp" class="btn btn-outline-dark">Quản lý Sản phẩm</a>
        <a href="index.php?act=admin-list-tk" class="btn btn-dark">Quản lý Tài khoản</a>
    </nav>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Danh sách Tài khoản</h3>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Số điện thoại</th>
                <th>Địa chỉ</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th width="15%">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listTaiKhoan as $tk): ?>
            <tr>
                <td><?= $tk['id'] ?></td>
                <td><?= htmlspecialchars($tk['user']) ?></td>
                <td><?= htmlspecialchars($tk['email']) ?></td>
                <td><?= htmlspecialchars($tk['tel'] ?? '') ?></td>
                <td><?= htmlspecialchars($tk['address'] ?? '') ?></td>
                <td>
                    <?php if ((int)$tk['role'] === 1): ?>
                        <span class="badge bg-primary">Admin</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Người dùng</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ((int)$tk['status'] === 1): ?>
                        <span class="badge bg-success">Hoạt động</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Bị khóa</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ((int)$tk['role'] === 1): ?>
                        <span class="text-muted small">Không thể khóa Admin</span>
                    <?php elseif ((int)$tk['status'] === 1): ?>
                        <a href="<?= BASE_URL ?>?act=admin-lock-tk&id=<?= $tk['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Bạn có chắc muốn khóa tài khoản <?= htmlspecialchars($tk['user']) ?>?');">
                            Khóa
                        </a>
                    <?php else: ?>
                        <span class="text-muted small">Đã khóa</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>