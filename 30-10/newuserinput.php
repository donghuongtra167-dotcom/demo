<?php
    $cdn_css = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
    $cdn_js = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm Người Dùng Mới</title>
    <link href="<?php echo $cdn_css; ?>" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container p-3">
        <div class="card shadow mt-5 mx-auto" style="max-width: 500px;">
            <div class="card-header text-center bg-success text-white">
                <h3 class="mb-0">➕ Thêm Người Dùng Mới</h3>
            </div>
            <div class="card-body">
                <form action="insertuser.php" method="POST">
                    <div class="mb-3">
                        <label for="uname" class="form-label">Tên người dùng:</label>
                        <input type="text" class="form-control" id="uname" name="uname" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="listofusers.php" class="btn btn-secondary">← Quay lại</a>
                        <button type="submit" class="btn btn-success">Lưu Người Dùng</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="<?php echo $cdn_js; ?>" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>