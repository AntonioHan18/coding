<?php

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

// print_r($_POST);

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$courseId = $_POST['course_id'];
$batchId = $_POST['batch_id'];

$sql = "INSERT INTO students (name,email,phone,batch_id,course_id) VALUES ('$name','$email',$phone,$batchId,$courseId)";

$query = mysqli_query($conn,$sql);

if($query){
    header("Location:student_list.php");
}else{
    die("query failed : ".mysqli_error($conn));
}

?>