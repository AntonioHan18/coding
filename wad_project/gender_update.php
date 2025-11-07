<?php 

$conn = mysqli_connect("localhost", "root", "password", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id = $_POST['id'];
$type = $_POST['type'];

$sql = "UPDATE gender SET type='$type' WHERE id=$id";
$query = mysqli_query($conn,$sql);

if($query){
    header("Location:gender_create_list.php");
}

?>