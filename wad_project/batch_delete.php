<?php

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id = $_GET['row_id'];

$sql = "DELETE FROM batches WHERE id=$id";

$query = mysqli_query($conn,$sql);

if($query){
    header("Location:batch_list.php");
}

?>