<?php 
	require_once "db.php";

	$uname = isset($_POST['uname']) ? $_POST['uname'] : "";
	$email = isset($_POST['email']) ? $_POST['email'] : "";
    
    // Kiểm tra tính hợp lệ đơn giản (có thể cải tiến thêm)
    if (!empty($uname) && !empty($email)) {
        
        $sql = "insert into users (name, email, date_created) values (?, ?, ?)";

        $db = new DbHelper();
        // Thực hiện chèn dữ liệu
        $last_id = $db->insert($sql, [$uname, $email, date('Y-m-d H:i:s')]);
    }
	
    // Chuyển hướng về trang danh sách sau khi chèn hoặc nếu chèn thất bại
	header("location: listofusers.php");
    exit(); // RẤT QUAN TRỌNG: Dừng script sau khi chuyển hướng
?>