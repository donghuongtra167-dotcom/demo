<?php
    // Bắt buộc gọi db.php
    require_once "db.php";
    $db = new DbHelper();
    
    // Khối try-catch để lấy danh sách Categories
    try {
        $categories = $db->select("SELECT id, name FROM categories ORDER BY name ASC");
    } catch (PDOException $e) {
        $categories = [];
        // Nếu lỗi xảy ra, PHP sẽ không dừng chương trình (trang không trắng)
    }
    
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Sản phẩm Mới</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container p-3">
        <div class="card shadow mt-5 mx-auto" style="max-width: 500px;">
            <div class="card-header text-center bg-success text-white">
                <h3 class="mb-0">➕ Thêm Sản phẩm Mới</h3>
            </div>
            <div class="card-body">
                <form action="insertproduct.php" method="POST">
                    
                    <div class="mb-3">
                        <label for="catid" class="form-label">Danh mục:</label>
                        <select class="form-select" id="catid" name="catid" required>
                            <?php if (empty($categories)): ?>
                                <option value="" disabled selected>⚠️ Vui lòng thêm Danh mục trước</option>
                            <?php else: ?>
                                <option value="" disabled selected>Chọn Danh mục</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat->id; ?>">
                                        <?php echo htmlspecialchars($cat->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pname" class="form-label">Tên Sản phẩm:</label>
                        <input type="text" class="form-control" id="pname" name="pname" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Giá (VNĐ):</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">⮨ Dashboard</a>
                        <div>
                            <a href="listproducts.php" class="btn btn-secondary me-2">← Quay lại Sản phẩm</a>
                            <button type="submit" class="btn btn-success">Lưu Sản phẩm</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo $cdn_js; ?>" crossorigin="anonymous"></script>
</body>
</html>