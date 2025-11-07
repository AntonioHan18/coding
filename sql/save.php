<?php

$connect = mysqli_connect("localhost","HHZ","asdffdsa","test");


if (!$connect) {
    die(mysqli_connect_error());
}

$name = $_POST["name"];
$price = $_POST["price"];
$stock = $_POST["stock"];

$sql = "INSERT INTO wad_shop (name,price,stock) VALUES ('$name',$price,$stock)";


if (mysqli_query($connect,$sql))
 {
header("Location:index.php");
}else{
    echo "Error: " . $sql . "<br>" . mysqli_error($connect);

}

?>

<!-- $connect = mysqli_connect("localhost", "HHZ", "asdffdsa", "test");

if (!$connect) {
    die(mysqli_connect_error());
}

$name = $_POST["name"];
$price = $_POST["price"];
$stock = $_POST["stock"];

// Validation
if (!empty($name) && is_numeric($price) && is_numeric($stock) && $price > 0 && $stock >= 0) {
    $sql = "INSERT INTO wad_shop (name, price, stock) VALUES ('$name', $price, $stock)";
    
    if (mysqli_query($connect, $sql)) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($connect);
    }
} else {
    echo "Invalid input data";
}

var_dump($name); -->
