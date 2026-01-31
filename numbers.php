<?php

$x = 10;
$y = 13;

echo $x . " + " . "$y". " = " .$x + $y . "<br>";
echo $x . " - " . "$y". " = " .$x - $y . "<br>";
echo $x . " / " . "$y". " = " .$x / $y . "<br>";
echo $x . " * " . "$y". " = " .$x * $y . "<br>";
echo $x . " % " . "$y". " = " .$x % $y . "<br>";
echo $x . " ** " . "$y". " = " .$x ** $y  . "<br> ";

$output = $x + $y;
echo $output . "<br>";

//INCREMENT OR DECREMENT
$num1 = 19;
$num2 = 14;

//INCREMENT /DECREMENT = 1
$num1 ++;
$num2 --;
echo $num1 . "<br>" . $num2 . "<br>" ;

//INCREMENT /DECREMENT = 2
$num1 += 2;
$num2 += 2;
echo $num1 . "<br>" . $num2 ;
echo "<br>";
//MIN OR MAX
echo "MIN:" . min($num1, $num2) . "<br>" . "MAX:" . max($num1, $num2);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>