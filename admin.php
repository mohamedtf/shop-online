<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<style>
    body {
  font-family: Arial, sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 0;
}

.container {
  max-width: 800px;
  margin: 40px auto;
  padding: 20px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
  text-align: center;
}

h1 {
  margin-bottom: 20px;
  color: #333;
}

/* الصورة */
.admin-img {
  width: 150px;      /* حجم مناسب */
  height: 150px;     /* تثبيت الطول */
  border-radius: 50%; /* شكل دائري (احذفها لو تبي صورة مربعة) */
  object-fit: cover;  /* ضبط تناسب الصورة */
  margin-bottom: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

/* النموذج */
.form-box {
  margin-top: 20px;
  text-align: left;
}

.form-group {
  margin-bottom: 15px;
}

label {
  display: block;
  font-weight: bold;
  margin-bottom: 5px;
}

input[type="text"], input[type="file"] {
  width: 100%;
  padding: 8px;
  border-radius: 8px;
  border: 1px solid #ccc;
}

button {
  padding: 10px 20px;
  background: #007bff;
  border: none;
  color: white;
  border-radius: 8px;
  cursor: pointer;
  transition: 0.3s;
}

button:hover {
  background: #0056b3;
}

a {
  display: inline-block;
  margin-top: 20px;
  color: #007bff;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

</style>



<body>
  <div class="container">
    <h1>Welcome Admin</h1>
    <img src="6011.jpg" alt="Admin Image" class="admin-img">
    
    <form action="" method="post" enctype="multipart/form-data" class="form-box">
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" name="name" id="name" placeholder="Enter product name">
      </div>
      
      <div class="form-group">
        <label for="price">Price</label>
        <input type="text" name="price" id="price" placeholder="Enter product price">
      </div>
      
      <div class="form-group">
        <label for="image">Upload Image</label>
        <input type="file" name="image" id="image">
      </div>
      
      <button type="submit" name="add">Add Product</button>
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
