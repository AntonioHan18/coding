<?php

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

print_r($_POST);

$title = $_POST['title'];
$fees = $_POST['fees'];
$content = $_POST['content'];

$sql = "INSERT INTO courses (title,fees,content) VALUES ('$title',$fees,'$content')";

$query = mysqli_query($conn,$sql);

if($query){
    header("Location:course_create_list.php");
}

?>