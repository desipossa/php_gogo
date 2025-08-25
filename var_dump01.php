<?php 
$num01 = 11;
$num02 = 3.12451212;
$name = 'leechanghun';
$bull = true;
$nt = null;
//$ud = undefined;
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>


<h2>
    <a href="/">home</a>
</h2>



<hr>




<body>
    <?php
   echo var_dump($num01).'<br>';
   echo var_dump($num02).'<br>';

   echo var_dump($name).'<br>';
   echo var_dump($bull).'<br>';
   echo var_dump($nt);
   ?>

</body>

</html>