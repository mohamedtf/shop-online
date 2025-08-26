<?php
include('connect.php');
$id=$_GET['id'];
$query=mysqli_query($con,"select * from products where id=$id");
$row=mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>validate</title>
</head>
<style>
input{
    display: none;
}
.main{
    width: 30%;
    padding: 20px;
    box-shadow: 1px 1px 10px silver;
    margin-top: 50px;
}


</style>

<body>
    <center>
        <div class="main">

          <form action="insert-card.php" method="post">
              <h2>want to buy</h2>
       <input type="text" name="id" id="id" value="<?php  echo $row['id'];?>">
       <input type="text" name="name" id="name" value="<?php  echo $row['name'];?>">
       <input type="text" name="price" id="price" value="<?php  echo $row['price'];?>">
       <button type="submit"  name="add" class='btn btn-warning'>validate</button>
       <br>
       <a href="client.php">products</a>
          </form>
        </div>
     
    </center>
</body>
</html>