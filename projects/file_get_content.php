<?php

// $file = "saveRecord.txt" ; // txt file // url webpage // json

// $content = file_get_contents($file);

// if ($content === false) {
//     echo "cannot read this file!";
// } else{
//     echo $content; 
// }


// $url = "https://fakestoreapi.com/products";

// $content = file_get_contents($url);
// $products = json_decode($content);

// if ($products && is_array($products)) {
//         foreach ($products as $product) {   
//           echo "productId".$product->id ."<br>";
//           echo "title".$product->title ."<br>";
//           echo "price".$product->price."<br>";
//           echo "description".$product->description."<br>";
//           echo "category".$product->category."<br>";
//           echo "image : <img src = '".$product->image."' width=100  ><br> <hr>";
//         // echo "image : <img src = \"".$product->image."\"><br> <hr>";


//         }
// }

$url = "https://fakestoreapi.com/products";
$content = file_get_contents($url);
if ($content === false) {
  var_dump($content);
}
$products = json_decode($content);
if ($products && is_array($products)) {
    foreach ($products as $product) {
      echo "Title: " . htmlspecialchars($product->title) . "<br>";
      echo "Price:". $product->price."<br>";
      echo "Image: <img src = '".$product->image."' width=100><br><hr>";
    }
}else {
    var_dump($products);
}

?>