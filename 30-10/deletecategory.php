<?php 
	// Bắt buộc phải gọi db.php
	require_once "db.php";
	$db = new DbHelper();

	// Lọc ID để đảm bảo đó là số nguyên dương
	$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : 0;
    
    if ($id > 0) {
        $sql = "DELETE FROM categories WHERE id = ?";

        try {
            // Gọi hàm delete()
            $rowsAffected = $db->delete($sql, [$id]);
            
            if ($rowsAffected > 0) {
                // Xóa thành công, chuyển hướng kèm trạng thái
                header("location: listcategories.php?status=deleted");
            } else {
                // Không tìm thấy ID để xóa
                header("location: listcategories.php?status=not_found");
            }
        } catch (PDOException $e) {
            // Lỗi Khóa ngoại (Danh mục có Sản phẩm)
            if (strpos($e->getMessage(), 'Cannot delete or update a parent row') !== false) {
                 header("location: listcategories.php?status=fk_error");
            } else {
                 // Lỗi SQL khác
                 header("location: listcategories.php?status=error");
            }
        }
    } else {
        header("location: listcategories.php");
    }
    exit(); 
?>