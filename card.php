<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>myproducts</title>
</head>

<style>
main{
    width: 50%;
    margin-top: 30px;
}
table{
    box-shadow: 1px 1px 10px silver;
}
thead {
   background-color:   #3498DB;
   color: blue;
   text-align: center;
}
tbody{
    text-align: center;
    background-color: #3498DB;
}

</style>
<body>
<center><h3>you product</h3></center>
<?php
include('connect.php');
$query=mysqli_query($con,"select * from addcard");
while ($row=mysqli_fetch_array($query)) {
    echo" <center>
        <main>
     <table class='table'>
     <thead>
        <tr>
         <th scope='col' >product name</th>
        <th scope='col'>product price</th>
         <th scope='col'>delete product</th>
        </tr>
     </thead>
     <tbody>
      <tr>
        <td> $row[name];</td>
         <td> $row[price]</td>
          <td><a href='del_card.php? id=$row[id]' class='btn btn-danger'>delete</a></td>
      </tr>

     </tbody>
     </table>

        </main>
            </center>";
}
?><center><a href="client.php">products</a></center>
   
</body>
</html>