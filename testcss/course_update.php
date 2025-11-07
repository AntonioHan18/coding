<?php

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

// print_r($_POST);

$id=$_POST['id'];
$title = $_POST['title'];
$fees = $_POST['fees'];
$content = $_POST['content'];

$sql = "UPDATE courses SET title = '$title',fees = $fees,content = '$content' WHERE id =$id";

$query = mysqli_query($conn,$sql);

if($query){
    header("Location:course_create_list.php");
}

?>