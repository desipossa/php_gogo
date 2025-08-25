<?php 
$num = 84;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h2>
        <a href="/">home</a>
    </h2>



    <hr>

    <?php

    echo "점수는 : $num<br>";

switch(round($num/10))
{
    case 10:
    case 9:
        echo "A";
        break;
    case 8:
        echo "B";
        break;
    default:
        echo "F";
}
?>




</body>

</html>