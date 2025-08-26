<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
include('connect.php');
$id=$_GET['id'];
$query=mysqli_query($con,"select * from products where id=$id ");
$row=mysqli_fetch_array($query);


?>

  <div class="container">
    <h1>update   data</h1>
    <form action="up.php" method="post" enctype="multipart/form-data" class="form-box">

<div class="form-group">
        <label for="id">id</label>
        <input type="text" name="id" id="id" placeholder="Enter product name" value="<?php  echo $row['id']  ?>">
      </div>

      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" placeholder="Enter product name" value="<?php  echo $row['name']  ?>">
      </div>
      
      <div class="form-group">
        <label for="price">Price</label>
        <input type="text" name="price" id="price" placeholder="Enter product price"   value="<?php  echo $row['price']  ?>">
      </div>
      
      <div class="form-group">
        <label for="image">Upload Image</label>
        <input type="file" name="image" id="image"   value="<?php  echo $row['image']  ?>">
      </div>
      
      <button type="submit" name="update">update Product</button>
    </form>
    <a href="products.php">all products</a>
  </div>

<?php
include('connect.php');
if (isset($_POST['add'])) {
    $name=mysqli_real_escape_string($con,$_POST['name']);
     $price=mysqli_real_escape_string($con,$_POST['price']);
$image_name=$_FILES['image']['name'];
$image_location=$_FILES['image']['tmp_name'];
$image_up="images/".$image_name;
if (move_uploaded_file($image_location,$image_up)) {
    
mysqli_query($con,"insert into products(name,price,image)values('$name','$price','$image_name')");
header('location:admin.php');
}

}



?>


</body>
</html>
