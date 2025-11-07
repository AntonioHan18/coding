<?php

$conn = mysqli_connect("Localhost","HHZ","asdffdsa","wad_school");

if (!$conn) {
    die("connection failed :".mysqli_connect());
}

// print_r($_POST);
$nation = $_POST['nation'];
$code = $_POST['code'];

$sql = "INSERT INTO nationality (nation,code) Values ('$nation','$code')";

$query = mysqli_query($conn,$sql);

if (!$query) {
    die("sql error :".mysqli_errno($conn));
}else{
    header("location:nationality_create_list.php");
}


?>