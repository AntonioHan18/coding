<?php

$connect = mysqli_connect("Localhost","HHZ","asdffdsa","test");

if (!$connect) {

    die("connection failed: ". mysqli_connect_error());
}

$brand = $_POST["brand"];
$model = $_POST["model"];
$price = $_POST["price"];

$sql = "INSERT INTO mobile_shop (brand,model,price) VALUES ('$brand','$model',$price)";

$query = mysqli_query($connect,$sql);

if (!$query) {

    echo "Data insertion failed";
} else{
    header("Location:app.php");
}

?>