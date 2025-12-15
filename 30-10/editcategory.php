<?php
    require_once "db.php";
    $db = new DbHelper();

    // Lấy ID từ URL (trên thanh địa chỉ)
    $id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : 0;
    
    $category = null;
    if ($id > 0) {
        try {
            // Lệnh SQL SELECT để lấy dữ liệu danh mục hiện tại theo ID
            $sql = "SELECT * FROM categories WHERE id = ?";
            
            // Dùng select() và lấy phần tử đầu tiên ([0])
            $results = $db->select($sql, [$id]); 
            if (!empty($results)) {
                $category = $results[0];
            }
        } catch (PDOException $e) {
            // Nếu lỗi CSDL, chuyển hướng
            header("location: listcategories.php");
            exit();
        }
    }
    
    // Nếu không tìm thấy danh mục hoặc ID không hợp lệ, chuyển hướng
    if ($category === null) {
        header("location: listcategories.php");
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
    <title>Sửa Danh mục: <?php echo htmlspecialchars($category->name); ?></title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container p-3">
        <div class="card shadow mt-5 mx-auto" style="max-width: 500px;">
            <div class="card-header text-center bg-warning text-white">
                <h3 class="mb-0">✏️ Sửa Danh mục ID: <?php echo $category->id; ?></h3>
            </div>
            <div class="card-body">
                <form action="updatecategory.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $category->id; ?>">

                    <div class="mb-3">
                        <label for="cname" class="form-label">Tên Danh mục:</label>
                        <input type="text" class="form-control" id="cname" name="cname" required 
                               value="<?php echo htmlspecialchars($category->name); ?>">
                    </div>
                    <div class="mb-3">
                        <label for="branch" class="form-label">Ngành hàng:</label>
                        <input type="text" class="form-control" id="branch" name="branch" required
                               value="<?php echo htmlspecialchars($category->branch); ?>">
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">⮨ Dashboard</a> 
                        <div>
                            <a href="listcategories.php" class="btn btn-secondary me-2">← Hủy</a>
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