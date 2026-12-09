<?php
function e($value): string
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f5f9; }
        .page-wrap { max-width: 1100px; margin: 35px auto; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 4px 18px rgba(0,0,0,.06); }
        .page-title { font-weight: 700; color: #24324a; }
        .table thead th { background: #eaf0f8; white-space: nowrap; }
    </style>
</head>
<body>
<div class="container page-wrap">
    <div class="mb-4">
        <h2 class="page-title">QUẢN LÝ SẢN PHẨM</h2>
        <p class="text-secondary mb-0">Bài thực hành PHP MVC – PDO – MySQL</p>
    </div>

    <?php if ($message !== ""): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card p-4 mb-4">
        <h5 class="mb-3">Thêm sản phẩm mới</h5>
        <form action="index.php?action=store" method="POST" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" maxlength="150" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Giá (VNĐ)</label>
                <input type="number" name="price" class="form-control" min="0" step="0.01" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Số lượng</label>
                <input type="number" name="quantity" class="form-control" min="0" step="1" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category["id"] ?>"><?= e($category["name"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
                <button type="reset" class="btn btn-outline-secondary">Nhập lại</button>
            </div>
        </form>
    </div>

    <div class="card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <h5 class="mb-0">Danh sách sản phẩm</h5>
            <form action="index.php" method="GET" class="d-flex gap-2">
                <select name="category_id" class="form-select">
                    <option value="">Tất cả danh mục</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int)$category["id"] ?>"
                            <?= $selectedCategory === (int)$category["id"] ? "selected" : "" ?>>
                            <?= e($category["name"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn btn-dark" type="submit">Lọc</button>
                <a href="index.php" class="btn btn-outline-secondary">Bỏ lọc</a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Danh mục</th>
                    <th style="width:100px">Thao tác</th>
                </tr>
                </thead>
                <tbody>
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= (int)$product["id"] ?></td>
                            <td><?= e($product["name"]) ?></td>
                            <td><?= number_format((float)$product["price"], 0, ",", ".") ?> đ</td>
                            <td><?= (int)$product["quantity"] ?></td>
                            <td><?= e($product["category_name"]) ?></td>
                            <td>
                                <form action="index.php?action=delete" method="POST"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                    <input type="hidden" name="id" value="<?= (int)$product["id"] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center text-secondary py-4">Không có sản phẩm trong danh mục này.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <p class="text-center text-secondary small mt-4">Shop DB MVC • PHP thuần + PDO + Bootstrap 5</p>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
