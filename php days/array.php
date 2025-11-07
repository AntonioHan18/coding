<?php 

$fruits = ["apple","orange","banana","kiwi","pear"];
$fruit2 = ["lemon","mango","grape"];
$num = [2,2,2,2,2,1];

// array_push($fruits,"lemon");
// array_shift($fruits);
// array_unshift($fruits,"lemon");
// $hok = array_pop($fruits);
// print_r($fruits);
// print_r($hok);

// $chunkedArray = array_chunk($fruits,2);
// print_r($chunkedArray);

// $MergedFruits = array_merge($fruits,$fruit2);

// $product = array_product($num);
    
// $sum = array_sum($num);

// $result = array_slice($fruits,0,3);

// $result = array_splice($fruits,1,3,["lime","berry"]);

// print_r($result);
// print_r($fruits);

// $isBanana = in_array('banana',$fruits);

// list($a,$b) = $fruits;
// print_r($a);
// print_r($b);

// $number = range(1,2,0.1);
// print_r($number);

// shuffle($fruit2);
// $result = array_reverse($fruit2);

// $result = array_unique($num);
// $result = join(",",$fruit2);
// $result = implode("--",$fruits);  

// $name = "Mg Mg";

// $age = 20;
// $result = compact("name","age");
// print_r($result);

// $result = count($num);

$person = [
    "name" => "Htoo Htoo",
    "age" => 20,
];

print_r($person);

$result = json_encode($person);
print_r($result);

$finalResult = json_decode($result,true);
print_r($finalResult);

?>