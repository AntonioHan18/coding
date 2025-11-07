<?php

$connect = mysqli_connect("Localhost","HHZ","asdffdsa","test");

if (!$connect) {

    die("connection failed: ". mysqli_connect_error());
}

$id = $_GET["row_id"];
// print_r($id);

$sql = "SELECT * FROM mobile_shop WHERE id = $id";

$query = mysqli_query($connect,$sql);

if (!$query) {
    echo "Data deletion failed";
} 

$row = mysqli_fetch_assoc($query);
// print_r($row);
?>

<form action="./update.php" method="post">

<h1>Editing Page</h1>

    <input type="hidden" name="id" id="id" value="<?= $row["id"] ?>" required><br><br>

    <label for="">Brand</label>
    <input type="text" name="brand" id="brand" value="<?= $row["brand"] ?>" required><br><br>

    <label for="">Model</label>
    <input type="text" name="model" id="model" value="<?= $row["model"] ?>" required><br><br>

    <label for="">Price</label>
    <input type="number" name="price" id="price" value="<?= $row["price"] ?>" required><br><br>

    <button type="submit">Update</button>

</form>