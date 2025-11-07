<?php

$connect = mysqli_connect("localhost", "HHZ", "asdffdsa", "test");

if (!$connect){
    die("connection failed: ".mysqli_connect_error());
}

$id = $_POST["id"];
$name = $_POST["name"];
$price = $_POST["price"];
$stock = $_POST["stock"];

// print_r($id);
print_r($name);
print_r($price);
print_r($stock);

$sql = "UPDATE wad_shop SET name = '$name', price = $price, stock = $stock WHERE id = $id";

$query = mysqli_query($connect,$sql);
if ($query){
    header("Location:list.php");
}else{
    echo "Error updating record: " . mysqli_errno($connect);
}



