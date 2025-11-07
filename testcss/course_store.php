<?php

$conn = mysqli_connect("Localhost","HHZ","asdffdsa","wad_school");

if(!$conn){
    die("connection:failed".mysqli_connect_error()); 
}

// print_r($_POST);

$title = $_POST['title'];
$fees = $_POST['fees'];
$content = $_POST['content'];

$sql = "INSERT INTO courses(title,fees,content) VALUE ('$title',$fees,'$content')";

$query = mysqli_query($conn,$sql);

if (!$query) {
    die(mysqli_error($conn));
}else{
         header("Location:course_create_list.php");
}

?>