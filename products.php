
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Document</title>
</head>

<style>
    .card {
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
}

.card-img-top {
  width: 100%;
  height: 200px;         /* ثبات الارتفاع */
  object-fit: cover;     /* يضبط الصورة */
}

.card-body {
  padding: 1rem;
}

.card-title {
  font-weight: bold;
  font-size: 1.1rem;
  margin-bottom: 0.5rem;
}

.card-text {
  color: #333;
  font-size: 1rem;
  margin-bottom: 1rem;
}

.btn {
  border-radius: 8px;
  padding: 6px 14px;
  font-size: 0.9rem;
  font-weight: 500;
}

</style>

<body class="p-4">

<div class="container my-5">
  <div class="row justify-content-center">
    <?php
    include('connect.php');
    $query = mysqli_query($con,"SELECT * FROM products");
    while ($row = mysqli_fetch_array($query)) {
      echo "
      <div class='col-md-3 col-sm-6 mb-4'>
        <div class='card h-100'>
          <img src='images/".$row['image']."' class='card-img-top' alt='product'>
          <div class='card-body text-center'>
            <h5 class='card-title'>".$row['name']."</h5>
            <p class='card-text'>".$row['price']."$</p>
            <a href='delete.php?id=".$row['id']."' class='btn btn-primary btn-sm me-2'>delete</a>
            <a href='update.php?id=".$row['id']."' class='btn btn-success btn-sm'>update</a>
          </div>
        </div>
      </div>
      ";
    }
    ?>
  </div>
</div>

</body>

</html>