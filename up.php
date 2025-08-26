<?php
include('connect.php');
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $price = mysqli_real_escape_string($con, $_POST['price']);

    $image_name = $_FILES['image']['name'];
    $image_location = $_FILES['image']['tmp_name'];
    $image_up = "images/" . $image_name;

    if (!empty($image_name)) {
        // إذا اختار صورة جديدة
        move_uploaded_file($image_location, $image_up);
        $sql = "UPDATE products SET name='$name', price='$price', image='$image_up' WHERE id=$id";
    } else {
        // إذا ما اختار صورة جديدة
        $sql = "UPDATE products SET name='$name', price='$price' WHERE id=$id";
    }

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Product updated successfully');</script>";
        header("Location: products.php");
        exit();
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>
