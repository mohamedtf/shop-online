<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

include('connect.php');
    $id=$_GET['id'];
  
mysqli_query($con,"delete from products where id=$id");
    header('location:products.php');
    ?>
</body>
</html>