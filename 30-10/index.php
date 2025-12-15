<?php
    // Cấu hình CDN cho Bootstrap
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Quản lý Hệ thống</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .card-link-box {
            transition: transform 0.2s;
        }
        .card-link-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>
<body>
    <div class="container p-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary">🛠️ Dashboard Quản lý Hệ thống</h1>
            <p class="lead text-secondary">Chọn chức năng bạn muốn thực hiện.</p>
        </div>

        <div class="row g-4 justify-content-center">

            <div class="col-md-6 col-lg-4">
                <a href="listofusers.php" class="card card-link-box text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="fs-1 mb-3 text-success">👤</div>
                        <h5 class="card-title fw-bold text-dark">Quản lý Người dùng</h5>
                        <p class="card-text text-muted">Thêm, xem, sửa, xóa thông tin Users.</p>
                        <span class="btn btn-sm btn-outline-success mt-2">Truy cập →</span>
                    </div>
                </a>
            </div>
            
            <div class="col-md-6 col-lg-4">
                <a href="listcategories.php" class="card card-link-box text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="fs-1 mb-3 text-primary">📂</div>
                        <h5 class="card-title fw-bold text-dark">Quản lý Danh mục</h5>
                        <p class="card-text text-muted">Thêm, sửa, xóa các Danh mục (Categories).</p>
                        <span class="btn btn-sm btn-outline-primary mt-2">Truy cập →</span>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="listproducts.php" class="card card-link-box text-decoration-none shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="fs-1 mb-3 text-info">📦</div>
                        <h5 class="card-title fw-bold text-dark">Quản lý Sản phẩm</h5>
                        <p class="card-text text-muted">Thêm, sửa, xóa các Sản phẩm và liên kết Danh mục.</p>
                        <span class="btn btn-sm btn-outline-info mt-2">Truy cập →</span>
                    </div>
                </a>
            </div>

        </div>
    </div>
    
    <script src="<?php echo $cdn_js; ?>" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>