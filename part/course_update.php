<?php

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_crud");
if(!$conn){
    die("connection:failed".mysqli_connect_error()); 
}

print_r($_POST);    

$new_id = $_POST['new_id'];
$id = $_POST['id'];
$title = $_POST['title'];
$fees = $_POST['fees'];
$content = $_POST['content'];

$sql = "UPDATE courses SET id = $new_id, title = '$title',fees = $fees,content = '$content' WHERE id =$id";

$query = mysqli_query($conn,$sql);
// var_dump($query);

if (!$query) {
    die("query failed :".mysqli_error($conn));
}else{
         header("Location:course_create_list.php");
}

?>
