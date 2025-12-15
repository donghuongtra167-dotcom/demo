<?php
    require_once "db.php";
    
    // Lấy ID và lọc số nguyên
    $id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : null;
    $uname = isset($_POST['uname']) ? $_POST['uname'] : "";
    $email = isset($_POST['email']) ? $_POST['email'] : "";
    // Lấy Ngày tạo
    $date_created = isset($_POST['date_created']) ? $_POST['date_created'] : "";
    
    // Kiểm tra dữ liệu hợp lệ: ID phải là số nguyên hợp lệ, và các trường khác không được rỗng
    if ($id !== null && $id !== false && !empty($uname) && !empty($email) && !empty($date_created)) {
        
        $db = new DbHelper();
        
        // CÂU LỆNH SQL UPDATE CHÍNH XÁC
        // Phải đảm bảo thứ tự các tham số (?) khớp với thứ tự các giá trị trong mảng
        $sql = "UPDATE users SET name = ?, email = ?, date_created = ? WHERE id = ?";
        
        try {
            // Thực thi cập nhật
            $rowsAffected = $db->update($sql, [$uname, $email, $date_created, $id]);
            
            // Nếu $rowsAffected > 0, tức là cập nhật thành công
        } catch (PDOException $e) {
            // Nếu có lỗi SQL (ví dụ: định dạng ngày sai), bạn có thể ghi log lỗi ở đây
            // echo "Lỗi cập nhật: " . $e->getMessage();
        }
    }
    
    // Chuyển hướng về trang danh sách
    header("location: listofusers.php");
    exit(); 
?>