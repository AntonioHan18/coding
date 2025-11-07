<?php

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$type = $_POST['type'];

$sql = "INSERT INTO `gender`(`type`) VALUES ('$type')";
$query = mysqli_query($conn,$sql);
if($query){
    header("Location:gender_create_list.php");
}

?>