<?php

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id=$_POST['id'];
$nation = $_POST['nation'];
$code = $_POST['code'];

$sql = "UPDATE nationality SET nation = '$nation',code = $code WHERE id =$id";

$query = mysqli_query($conn,$sql);

if($query){
    header("Location:nationality_create_list.php");
}

?>