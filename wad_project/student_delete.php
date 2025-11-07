<?php
// connect mysql
$conn = mysqli_connect("localhost", "root", "password", "wad_school");


if (!$conn) {
    die(mysqli_connect_errno());
}

$id=$_GET['row_id'];

$sql = "DELETE FROM students WHERE id=$id";
$query = mysqli_query($conn,$sql);
if($query){
    header("Location:student_list.php");
}

?>