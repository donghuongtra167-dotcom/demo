<?php
	require_once "db.php";
	$db = new DbHelper();

	$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : 0;
	
	if ($id > 0)
	{
		$sql = "DELETE FROM products WHERE id = ?";
		
        try {
            // Gọi hàm delete()
            $rowsAffected = $db->delete($sql, [$id]);
            
            if ($rowsAffected > 0) {
                 header("location: listproducts.php?status=deleted");
            } else {
                 header("location: listproducts.php?status=not_found");
            }
        } catch (PDOException $e) {
            // Nếu lỗi CSDL, chuyển hướng
            header("location: listproducts.php?status=error");
        }
	} else {
        header("location: listproducts.php"); 
    }
    exit();
?>