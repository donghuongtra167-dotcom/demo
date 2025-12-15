<?php
    require_once "db.php";
    $db = new DbHelper();
    
    // Đảm bảo khối try-catch nếu bảng chưa tồn tại
    try {
        $sql = "SELECT * FROM categories ORDER BY id ASC"; 
        $st = $db->select($sql);
    } catch (PDOException $e) {
        // Nếu có lỗi SQL (chưa tạo bảng), đặt mảng rỗng để tránh lỗi foreach
        $st = [];
        // Nếu bạn muốn hiển thị lỗi SQL cụ thể: 
        // die("Lỗi CSDL: " . $e->getMessage()); 
    }
    
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Danh mục</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    
    <?php
    $status = isset($_GET['status']) ? $_GET['status'] : '';
    if ($status === 'fk_error'):
    ?>
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ❌ **Lỗi Xóa:** Không thể xóa Danh mục này vì nó đang chứa các Sản phẩm liên quan (Lỗi Khóa ngoại). Vui lòng xóa Sản phẩm trước!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php 
    elseif ($status === 'deleted'):
    ?>
     <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✅ **Thành công:** Đã xóa Danh mục!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php 
    elseif ($status === 'not_found'):
    ?>
     <div class="container mt-3">
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            ⚠️ **Cảnh báo:** Không tìm thấy Danh mục để xóa.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php 
    endif; 
    ?>
    <div class="container p-3">
        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h3 class="mb-0">📋 Quản lý Danh mục (Categories)</h3>
            </div>
            <div class="card-body"> 
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead>
                            <tr> 
                                <th style="width: 5%">ID</th>
                                <th>Tên Danh mục</th>
                                <th>Ngành hàng (Branch)</th>
                                <th style="width: 15%" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($st)): ?>
                            <tr><td colspan="4" class="text-center text-muted">Chưa có Danh mục nào trong cơ sở dữ liệu.</td></tr>
                        <?php else: ?>
                            <?php foreach ($st as $k): ?>
                            <tr> 
                                <td><?php echo $k->id; ?></td>
                                <td><?php echo htmlspecialchars($k->name); ?></td> 
                                <td><?php echo htmlspecialchars($k->branch); ?></td>
        <td class="text-center">
    <a href="editcategory.php?id=<?php echo $k->id;?>" class="btn btn-sm btn-warning me-2" title="Chỉnh sửa">✏️</a>
    
    <a href="deletecategory.php?id=<?php echo $k->id;?>" class="btn btn-sm btn-danger" title="Xóa">🗑️</a>
</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div>Tổng số danh mục: **<?php echo count($st); ?>**</div>
                <div>
                    <a href="index.php" class="btn btn-secondary me-2">⮨ Dashboard</a> 
                    <a href="newcategoryinput.php" class="btn btn-success">➕ Thêm Danh mục Mới</a>
                    <a href="listproducts.php" class="btn btn-info ms-2">→ Quản lý Sản phẩm</a>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo $cdn_js; ?>" crossorigin="anonymous"></script>
</body>
</html>