<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
        <h2>hello world</h2>

        <form action="index.php" method="post">

        <label for="name">Name</label><br>
        <input type="text" id="name" name="name"><br>   
        <label for="password">Password</label> <br>
        <input type="password" id="password" name="password"><brz>
        <label for="email">email</label><br>    
        <input type="email" id="email" name="email"> <br><br> 
        <input type="submit" value="submit">
        </form> 

<?php


$name =$_REQUEST["name"];
$password = $_REQUEST["password"];
$email = $_REQUEST["email"];
echo "Name is $name & password is $password , email is $email";
 ?>

</body>
