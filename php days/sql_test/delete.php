<?php

$connect = mysqli_connect("Localhost","HHZ","asdffdsa","test");

if (!$connect) {

    die("connection failed: ". mysqli_connect_error());
}

$id = $_GET["row_id"];
// print_r($id);

$sql = "DELETE FROM mobile_shop WHERE id = $id";

$query = mysqli_query($connect,$sql);

if (!$query) {

    echo "Data deletion failed";
} else{
    header("Location:app.php");
}

?>