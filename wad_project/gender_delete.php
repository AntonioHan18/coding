<?php 

$con = mysqli_connect("localhost","root","password","wad_school");

if (!$con) {
    die(mysqli_connect_errno());
}

$id = $_GET['row_id'];

$sql = "DELETE FROM gender WHERE id=$id";
$query = mysqli_query($con,$sql);

if($query){
    header("Location:gender_create_list.php");
}

?>