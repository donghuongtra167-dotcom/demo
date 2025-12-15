<?php
    require_once "db.php";
    $db = new DbHelper();
    
    // Khối try-catch là BẮT BUỘC để tránh trang trắng nếu có lỗi SQL
    try {
        // CÂU LỆNH SQL CÓ KHẢ NĂNG BỊ LỖI
        $sql = "SELECT p.*, c.name AS category_name 
                FROM products p 
                INNER JOIN categories c ON p.catid = c.id 
                ORDER BY p.id ASC"; 
        $st = $db->select($sql);
        
    } catch (PDOException $e) {
        // *** BỎ COMMENT DÒNG DƯỚI ĐỂ XEM LỖI CSDL CỤ THỂ ***
        die("<h1>LỖI CSDL</h1><p>Vui lòng kiểm tra tên các cột trong câu lệnh JOIN (p.catid và c.id có đúng không?).</p><p>Chi tiết Lỗi: " . htmlspecialchars($e->getMessage()) . "</p>");
        // ******************************************************
        $st = [];
    }
    
    

    
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách Sản phẩm</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    <div class="container p-3">
        <div class="card shadow">
            <div class="card-header text-center bg-info text-white">
                <h3 class="mb-0">📦 Quản lý Sản phẩm (Products)</h3>
            </div>
            <div class="card-body"> 
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead>
                            <tr> 
                                <th style="width: 5%">ID</th>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Danh mục</th>
                                <th style="width: 15%" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($st)): ?>
                            <tr><td colspan="5" class="text-center text-muted">Chưa có Sản phẩm nào trong cơ sở dữ liệu.</td></tr>
                        <?php else: ?>
                            <?php foreach ($st as $p): ?>
                            <tr> 
                                <td><?php echo $p->id; ?></td>
                                <td><?php echo htmlspecialchars($p->name); ?></td> 
                                <td><?php echo number_format($p->price, 0, ',', '.'); ?> VNĐ</td>
                                <td><?php echo htmlspecialchars($p->category_name); ?></td>
                                <td class="text-center">
                                    <a href="editproduct.php?id=<?php echo $p->id;?>" class="btn btn-sm btn-warning me-2" title="Chỉnh sửa">✏️</a>
                                    <a href="deleteproduct.php?id=<?php echo $p->id;?>" class="btn btn-sm btn-danger" title="Xóa">🗑️</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div>Tổng số sản phẩm: **<?php echo count($st); ?>**</div>
                <div>
                    <a href="index.php" class="btn btn-secondary me-2">⮨ Dashboard</a>
                    <a href="newproductinput.php" class="btn btn-success">➕ Thêm Sản phẩm Mới</a>
                    <a href="listcategories.php" class="btn btn-primary ms-2">← Quản lý Danh mục</a>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo $cdn_js; ?>" crossorigin="anonymous"></script>
</body>
</html>