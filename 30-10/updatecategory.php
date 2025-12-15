<?php 
	// Bắt buộc gọi db.php để sử dụng DbHelper
	require_once "db.php";

    // 1. Lọc và lấy dữ liệu từ POST
	$id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : 0;
	$cname = isset($_POST['cname']) ? $_POST['cname'] : "";
	$branch = isset($_POST['branch']) ? $_POST['branch'] : "";
    
    // 2. Kiểm tra đủ ID và tên danh mục không rỗng
    if ($id > 0 && !empty($cname)) {
        
        // Cú pháp SQL UPDATE, sử dụng dấu hỏi chấm (?) cho Prepared Statement
        $sql = "UPDATE categories SET name = ?, branch = ? WHERE id = ?";

        $db = new DbHelper();
        
        // 3. Thực hiện cập nhật dữ liệu. Các giá trị phải tương ứng với thứ tự dấu ?
        // [Tên mới, Ngành hàng mới, ID cần cập nhật]
        $db->update($sql, [$cname, $branch, $id]);
    }
	
    // 4. Chuyển hướng người dùng về trang danh sách
	header("location: listcategories.php?status=updated"); // Thêm status để hiển thị thông báo thành công
    exit(); 
?>