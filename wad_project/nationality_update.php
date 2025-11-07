<?php 
$conn = mysqli_connect("localhost", "root", "password", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id=$_POST['id'];
$nation=$_POST['nation'];
$nationcode=$_POST['nationcode'];

$sql = "UPDATE nationality SET nation='$nation',nation_code='$nationcode' WHERE id=$id";
$query = mysqli_query($conn,$sql);

if($query){
    header("Location:nationality_create_list.php");
}

?>