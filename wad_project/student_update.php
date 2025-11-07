<?php
$conn = mysqli_connect("localhost", "root", "password", "wad_school");

if (!$conn) {
    die(mysqli_connect_errno());
}

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$courseId = $_POST['course_id'];
$batchId = $_POST['batch_id'];

$sql = "UPDATE students SET name='$name',email='$email',phone_number=$phone,batch_id=$batchId,course_id=$courseId WHERE id=$id";
$query = mysqli_query($conn,$sql);

if($query){
    header("Location:student_list.php");
}
?>