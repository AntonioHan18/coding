<?php

$connect = mysqli_connect("localhost", "HHZ", "asdffdsa", "test");

if (!$connect){
    die(mysqli_connect_error());
}

$id = $_GET["row_id"];

$sql = "SELECT * FROM wad_shop WHERE id = $id";

$query = mysqli_query($connect,$sql);

$row = mysqli_fetch_assoc($query);

// print_r($row);  
?> 

<form action="./update.php" method="post" >

    <input type="hidden" name="id" value= "<?=$row['id']?>" >

    <label for="name">Fruit</label>
    <input type="text" name="name" value= "<?=$row['name']?>"><br><br>

    <label for="price">price</label>
    <input type="number" name="price" value= "<?=$row['price']?>" ><br><br>

    <label for="stock">stock</label>
    <input type="text" name="stock" value= "<?=$row['stock']?>"><br><br>

    <button  type = "submit">Update</button>    
</form>