<?php 
	// Bắt buộc phải gọi db.php để sử dụng lớp DbHelper và phương thức insert()
	require_once "db.php";

    // 1. Lấy dữ liệu từ form (sử dụng tên 'cname' và 'branch' đã đặt trong newcategoryinput.php)
	$cname = isset($_POST['cname']) ? $_POST['cname'] : "";
	$branch = isset($_POST['branch']) ? $_POST['branch'] : "";
    
    // 2. Kiểm tra nếu tên danh mục không rỗng thì tiến hành chèn
    if (!empty($cname)) {
        // Cú pháp SQL INSERT, sử dụng dấu hỏi chấm (?) cho Prepared Statement
        $sql = "INSERT INTO categories (name, branch) VALUES (?, ?)";

        // Khởi tạo đối tượng DbHelper
        $db = new DbHelper();
        
        // Thực hiện chèn dữ liệu. Mảng [$cname, $branch] tương ứng với 2 dấu ?
        $db->insert($sql, [$cname, $branch]);
    }
	
    // 3. Chuyển hướng người dùng về trang danh sách để xem kết quả
	header("location: listcategories.php");
    exit(); // Luôn luôn gọi exit() sau header() để đảm bảo chuyển hướng
?>