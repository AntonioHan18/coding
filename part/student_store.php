<?php

$conn = mysqli_connect("localhost","HHZ","asdffdsa","wad_crud");
if(!$conn){
    die("connection:failed".mysqli_connect_error()); 
}

print_r($_POST);

$name = $_POST['name'];
$email= $_POST['email'];
$phone = $_POST["phone"];
$course_id = $_POST['course_id'];
$batch_id = $_POST['batch_id'];

$sql = "INSERT INTO students (name,email,phone,course_id,batch_id)
        VALUES ('$name','$email',$phone,$course_id,$batch_id)";

$query = mysqli_query($conn,$sql);

if (!$query) {
    die('query failed :'.mysqli_error($conn));
}
else{
         header("Location:student_list.php");
}

?>