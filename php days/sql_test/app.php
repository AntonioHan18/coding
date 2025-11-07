<?php

$connect = mysqli_connect("Localhost","HHZ","asdffdsa","test");

if (!$connect) {
    die("conncetion failed: ". mysqli_connect_errno());
}

$sql = "SELECT * FROM mobile_shop";

$query = mysqli_query($connect,$sql);

?>

<!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
</style>
</head>
<body>

<h2>Phone Order List Table</h2>

<table>
    <thead>

    <tr>
    <th>id</th>
    <th>brand</th>
    <th>model</th>
    <th>price</th>
    <th>edit</th>
    <th>delete</th>
    <th><a href="index.php">Add-Item</a></th>
  </tr>
    </thead>
 
    <tbody>

        <?php

        while ($row = mysqli_fetch_assoc($query)) :
        ?>
        <tr>
            <td><?=$row['id'] ?></td>
            <td><?=$row['brand'] ?></td>
            <td><?=$row['model'] ?></td>
            <td><?=$row['price'] ?></td>
            <td><a href="./edit.php?row_id= <?=$row["id"] ?>">Edit</a></td>
            <td><a onclick="return confirm('Are u sure to delete')" href="./delete.php?row_id= <?= $row["id"] ?>">Delete</a></td>
        </tr>

        <?php endwhile; ?>

        </tbody>
  
  </table>
  
  </body>
  </html>