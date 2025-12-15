<?php
    // KHÔNG CÓ LỆNH REQUIRE_ONCE NÀO TRONG FILE NÀY
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Danh mục Mới</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container p-3">
        <div class="card shadow mt-5 mx-auto" style="max-width: 500px;">
            <div class="card-header text-center bg-success text-white">
                <h3 class="mb-0">➕ Thêm Danh mục Mới</h3>
            </div>
            <div class="card-body">
                <form action="insertcategory.php" method="POST">
                    <div class="mb-3">
                        <label for="cname" class="form-label">Tên Danh mục:</label>
                        <input type="text" class="form-control" id="cname" name="cname" required>
                    </div>
                    <div class="mb-3">
                        <label for="branch" class="form-label">Ngành hàng:</label>
                        <input type="text" class="form-control" id="branch" name="branch" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-secondary">⮨ Dashboard</a> 
                        <div>
                            <a href="listcategories.php" class="btn btn-secondary me-2">← Quay lại Danh mục</a>
                            <button type="submit" class="btn btn-success">Lưu Danh mục</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo $cdn_js; ?>" crossorigin="anonymous"></script>
</body>
</html>