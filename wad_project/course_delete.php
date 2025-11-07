<?php

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

    $id=$_GET['row_id'];

    $sql = "DELETE FROM courses WHERE id=$id";

    $query = mysqli_query($conn,$sql);

    if($query){
        header("Location:course_create_list.php");
    }else{
        echo "Error at Deleting Process";
    }



?>