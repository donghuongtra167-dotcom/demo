<?php
    // Ham do nguoi dung dinh nghia
    function DrawTable($row, $col)
    {
        echo "<table border=1 style='color:red'>";
        for ($r=1; $r<=$row; $r++){
            echo "<tr>";
            for ($c=1; $c<=$col; $c++)
                echo "<td> any text here </td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    DrawTable(4,5);
echo "<br>";
function Add2Number ($x = 1, $y = 1) {
    return $x + $y;
}
$c = Add2Number (51, 4);
echo $c;

 ?>

