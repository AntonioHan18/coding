<?php

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id = $_POST["id"];
$type = $_POST["type"];

$sql = "UPDATE `gender` SET type = '$type' where id = $id";
$query = mysqli_query($conn,$sql);
if($query){
    header("Location:gender_create_list.php");
}

?>