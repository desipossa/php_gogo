<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php 
$allday = date('Y/m/d');
$h = date('H');
$m = date('i');
$s = date('s');



if($h > 12) {
    $ap ="오후";
    $h %= 12;
} else {
    $ap ="오전";
}
?>


    현재접속일시 : <?=$allday?> <?=$ap?> <?=$h?>시 <?=$m?>분 <?=$s?>초
</body>

</html>