<?php 
	require_once "db.php";

    // Lọc dữ liệu từ form
	$catid = isset($_POST['catid']) ? filter_var($_POST['catid'], FILTER_VALIDATE_INT) : null;
	$pname = isset($_POST['pname']) ? $_POST['pname'] : "";
	$price = isset($_POST['price']) ? $_POST['price'] : "";
    
    // Kiểm tra dữ liệu hợp lệ
    if ($catid !== null && $catid !== false && !empty($pname) && is_numeric($price)) {
        
        $sql = "INSERT INTO products (catid, name, price) VALUES (?, ?, ?)";

        $db = new DbHelper();
        // Chèn dữ liệu vào bảng products
        $db->insert($sql, [$catid, $pname, $price]);
    }
	
	header("location: listproducts.php");
    exit();
?>