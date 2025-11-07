<?php

$connect = mysqli_connect("Localhost","HHZ","asdffdsa","test");

if (!$connect) {

    die("connection failed: ". mysqli_connect_error());
}

$id = $_POST["id"];
$brand = $_POST["brand"];
$model = $_POST["model"];
$price = $_POST["price"];

$sql = "UPDATE mobile_shop SET brand = '$brand',model= '$model',price=$price WHERE id = $id";

$query = mysqli_query($connect,$sql);

if (!$query) {

    echo "Data deletion failed";
} else{
    header("Location:app.php");
}

?>