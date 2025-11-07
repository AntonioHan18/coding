<?php 

$conn = mysqli_connect("localhost", "root", "password", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id= $_GET['row_id'];

$sql = "DELETE FROM nationality WHERE id=$id";
$query = mysqli_query($conn,$sql);
if($query){
    header("Location:nationality_create_list.php");
}

?>