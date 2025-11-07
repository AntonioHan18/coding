<?php 

// if(isset($_POST['name']) && isset($_POST['number']) && isset($_POST['email']) &&
// isset($_POST['address'])
// ){

if ($_SERVER["REQUEST_METHOD"] == 'POST') {

$name = htmlspecialchars($_POST["name"]);
$number = htmlspecialchars($_POST['number']);
$email = htmlspecialchars($_POST["email"]);
$address = htmlspecialchars($_POST["address"]);


$gender = htmlspecialchars($_POST["gender"]);  
$language = htmlspecialchars($_POST["language"]);   
$coursesArray = array_map("htmlspecialchars", $_POST["courses"]);
$courses = implode(",", $coursesArray);


echo " My name is $name and I'm $gender <br> Contact to $number, $email and $address <br> Studying in $courses,fav ones is $language";

}else{
    echo "invalid post method";
}


?>