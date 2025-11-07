<?php 

$conn = mysqli_connect("localhost", "root", "password", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
} 

$nation = $_POST['nation'];
$nationcode = $_POST['nationcode'];

$sql = "INSERT INTO nationality (nation,nation_code) VALUES ('$nation','$nationcode')";
$query = mysqli_query($conn,$sql);
if($query){
    header("Location:nationality_create_list.php");
}

?>