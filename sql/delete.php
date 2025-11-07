<?php 
$connect = mysqli_connect("localhost","HHZ","asdffdsa","test") ;

if (!$connect) {
    die(mysqli_connect_error());
}

$id = $_GET["row_id"];
// print_r($id);

$sql = "DELETE FROM wad_shop where id = $id";

$query = mysqli_query($connect,$sql);

if (!$query) {
    die(mysqli_error());
}else{
    header("Location:list.php");
}

?>