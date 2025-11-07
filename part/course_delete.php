<?php 

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_crud");
if (!$conn) {
    die("Connection failed: ".mysqli_connect_error());
}

// print_r($_GET);
$id = $_GET["row_id"];

$sql = "DELETE FROM courses where id = $id";

$query = mysqli_query($conn,$sql);

if (!$query) {
    die("query failed: ".mysqli_error($conn));
}else{{
    header("Location:course_create_list.php");
}}


?>