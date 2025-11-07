<?php

$connect = mysqli_connect("localhost","HHZ","asdffdsa","test");

if (!$connect) {
        die(mysqli_connect_errno($connect));
}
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

<h2>Product Table</h2>

<table>
    <thead>

    <tr>
    <th>name</th>
    <th>price</th>
    <th>stock</th>
    <th>edit</th>
    <th>delete</th>
    <th><a href="index.php">ADD FOOD</a></th>
  </tr>
    </thead>
 
    <tbody>

    <?php

$sql = "SELECT * FROM wad_shop ";

$query = mysqli_query($connect,$sql);

if (!$query) {
    die(mysqli_error());
}

    while ($row = mysqli_fetch_assoc($query)):
        ?>

        <tr>
        <td> <?=$row["name"] ?></td>
        <td> <?=$row["price"] ?></td>
        <td> <?=$row["stock"] ?></td>
        <td><a href="edit.php?row_id=<?=$row["id"] ?>">Edit</a></td>
        <td><a href="delete.php?row_id= <?= $row["id"] ?> " >Delete</a></td>

      </tr>

      <?php endwhile ?>
    
    </tbody>
  
</table>

</body>
</html>

