<?php
    require_once "db.php";
    $db = new DbHelper();
    
    // Lấy ID từ URL
    $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : 0;
    
    $product = null;
    $categories = [];

    if ($id > 0) {
        try {
            // 1. Lấy thông tin sản phẩm
            $product_results = $db->select("SELECT * FROM products WHERE id = ?", [$id]);
            if (!empty($product_results)) {
                $product = $product_results[0];
            }
            
            // 2. Lấy danh sách Categories
            $categories = $db->select("SELECT id, name FROM categories ORDER BY name ASC");

        } catch (PDOException $e) {
            // Nếu lỗi CSDL (ví dụ: bảng chưa tồn tại), chuyển hướng để tránh trang trắng
            header("location: listproducts.php");
            exit();
        }
    }
    
    // Nếu không tìm thấy sản phẩm hoặc ID không hợp lệ, chuyển hướng
    if ($product === null) {
        header("location: listproducts.php");
        exit();
    }
    
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa Sản phẩm: <?php echo htmlspecialchars($product->name); ?></title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container p-3">
        <div class="card shadow mt-5 mx-auto" style="max-width: 500px;">
            <div class="card-header text-center bg-warning text-white">
                <h3 class="mb-0">✏️ Sửa Sản phẩm ID: <?php echo $product->id; ?></h3>
            </div>
            <div class="card-body">
                <form action="updateproduct.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">

                    <div class="mb-3">
                        <label for="catid" class="form-label">Danh mục:</label>
                        <select class="form-select" id="catid" name="catid" required>
                            <?php if (empty($categories)): ?>
                                <option value="" disabled>⚠️ Không tìm thấy Danh mục</option>
                            <?php else: ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat->id; ?>"
                                            <?php echo ($cat->id == $product->catid) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="pname" class="form-label">Tên Sản phẩm:</label>
                        <input type="text" class="form-control" id="pname" name="pname" required
                               value="<?php echo htmlspecialchars($product->name); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Giá (VNĐ):</label>
                        <input type="number" step="0.01" class="form-control" id="price" name="price" required
                               value="<?php echo htmlspecialchars($product->price); ?>">
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">⮨ Dashboard</a>
                        <div>
                            <a href="listproducts.php" class="btn btn-secondary me-2">← Hủy</a>
                            <button type="submit" class="btn btn-warning text-white">Lưu Thay Đổi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo $cdn_js; ?>" crossorigin="anonymous"></script>
</body>
</html>