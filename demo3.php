<?php
//Tham so ham la tham chieu?//
function Swap ( int &$x, int &$y){
$c = $x;
$x = $y;
$y = $c;
}

$a = 5;
$b = 6;
echo " Trước khi đổi chỗ <br>";
echo $a."<br>";
echo $b."<br>";
echo " Sau khi đổi chỗ <br>";
Swap ($a,$b);
echo $a."<br>";
echo $b."<br>";
echo "<br>";
//array//
$cars = array( "Nam", "Chi", "Trà");
var_dump($cars);
echo "<br>";
echo count($cars). "<br>"; //đếm số phần tử cua mảng//
$cars[1] = "Duyen";
var_dump ($cars);
echo "<br>";
array_push ($cars, "duynnguyen");
var_dump ($cars);
echo count($cars). "<br>"; //đếm số phân tử của mảng//
echo "<br>";

//nghiên cứu thêm về hàm sort array khác (mảng 2 chiều)
$cars = array(
    array ("Toyota", 5, "500m"),
    array ("Volvo", 5+2, "1b"),
    array ("Toyota", 5, "900m"),
);
for ($i = 0; $i<3;$i++){
    for ($j=0; $j <3; $j++){
        echo $cars[$i] [$j]. " | ";
    }
    echo "<br>";
}
echo "<br>";

//
 ?>

