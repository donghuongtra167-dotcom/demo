<?php
$_FILE = fopen ('data.txt','r');
while (!feof ($_FILE)){
    echo fgetc ($_FILE);
    echo '<br>';
}
/*
$txt1 = " Noi dung moi se duoc ghi vao file\n";
fwrite($file, $txt1 );
$txt2 = " Noi dung tiep theo se ghi vao file\n";
fwrite ($file, $txt2 );
fclose ($_FILE);
echo " Ghi file thanh cong";
*/
echo " Doc file thanh cong";
?>