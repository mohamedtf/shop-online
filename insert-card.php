<?php
include('connect.php');
if (isset($_POST['add'])) {
    
  $name=mysqli_real_escape_string($con,$_POST['name']);
  $price=mysqli_real_escape_string($con,$_POST['price']);
$insert="insert into addcard (name , price) values ('$name','$price')";
mysqli_query($con,$insert);
header('location:card.php');

}


?>