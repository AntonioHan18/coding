<?php

$conn = mysqli_connect("localhost", "HHZ", "asdffdsa", "wad_crud");
if (!$conn) {
    die("connection:failed" . mysqli_connect_error());
}

print_r($_POST);

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$course_id = $_POST['course_id'];
$batch_id = $_POST['batch_id'];

$sql = "UPDATE students SET name='$name', email='$email', phone='$phone', course_id=$course_id, batch_id=$batch_id WHERE id=$id";

$query = mysqli_query($conn, $sql);

if (!$query) {
    die('query failed :' . mysqli_error($conn));
} else {
    header("Location:student_list.php");
}

?>