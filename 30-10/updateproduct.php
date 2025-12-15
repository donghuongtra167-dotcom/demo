<?php 
	require_once "db.php";

    $id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : 0;
	$catid = isset($_POST['catid']) ? filter_var($_POST['catid'], FILTER_VALIDATE_INT) : null;
	$pname = isset($_POST['pname']) ? $_POST['pname'] : "";
	$price = isset($_POST['price']) ? $_POST['price'] : "";
    
    if ($id > 0 && $catid !== null && $catid !== false && !empty($pname) && is_numeric($price)) {
        
        $sql = "UPDATE products SET catid = ?, name = ?, price = ? WHERE id = ?";

        $db = new DbHelper();
        $db->update($sql, [$catid, $pname, $price, $id]);
    }
	
	header("location: listproducts.php");
    exit();
?>