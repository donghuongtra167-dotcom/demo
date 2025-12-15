<?php
    require_once "db.php";
    $db = new DbHelper();
    
    try {
        $sql = "SELECT id, name, email, date_created FROM users ORDER BY id ASC"; 
        $st = $db->select($sql);
    } catch (PDOException $e) {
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
    <title>Danh sách người dùng hệ thống</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
    
    <div class="container p-3">
        <div class="card shadow">
            <div class="card-header text-center bg-primary text-white">
                <h3 class="mb-0">👥 Danh sách người dùng hệ thống</h3>
            </div>
            <div class="card-body"> 
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle">
                        <thead>
                            <tr> 
                                <th style="width: 5%">ID</th>
                                <th>Tên người dùng</th>
                                <th>Email</th>
                                <th style="width: 15%">Ngày tạo</th>
                                <th style="width: 15%" class="text-center">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($st)): ?>
                            <tr><td colspan="5" class="text-center text-muted">Chưa có người dùng nào trong cơ sở dữ liệu.</td></tr>
                        <?php else: ?>
                            <?php foreach ($st as $u): ?>
                            <tr> 
                                <td><?php echo $u->id; ?></td>
                                <td><?php echo htmlspecialchars($u->name); ?></td> 
                                <td><?php echo htmlspecialchars($u->email); ?></td>
                                
                                <td><?php echo isset($u->date_created) ? $u->date_created : ''; ?></td>
                                
                                <td class="text-center">
                                    <a href="edituser.php?id=<?php echo $u->id;?>" class="btn btn-sm btn-warning me-2" title="Chỉnh sửa">✏️</a>
                                    <a href="deleteuser.php?id=<?php echo $u->id;?>" class="btn btn-sm btn-danger" title="Xóa">🗑️</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div>Tổng số user: **<?php echo count($st); ?>**</div>
                <div>
                    <a href="index.php" class="btn btn-secondary me-2">⮨ Dashboard</a> 
                    <a href="newuserinput.php" class="btn btn-success">➕ Thêm User Mới</a>
                </div>
            </div>
        </div>
    </div>
    <script src="<?php echo $cdn_js; ?>" crossorigin="anonymous"></script>
</body>
</html>