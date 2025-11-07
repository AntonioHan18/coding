<?php 

// $number = 123;

// $typeCasting = (string) $number;

// var_dump($typeCasting);

// $a = (string) 123;

// $b = (int) '23';

// $result = $a - $b;

// var_dump($result);

// $float = 5.6;
// $integer = (int) $float;

// $integer = 55;
// $float = (float) $integer;

// var_dump($float);

// $array = ["name" => "Han Han","age" => "20"];
// $object = (object) $array;
// var_dump($object);

// $object = (object) ["name" => "Han Han","age" => "20"];
// $array = (array) $object;
// var_dump($array);

$object = (object) ["name" => "Han Han","age" => "20"];
$array = get_object_vars($object);// convert object to array
var_dump($array);

// $boolTrue = true;
// $result = (string) $boolTrue;
// var_dump($result);

$a = null;
$intValue = (int) $a;
$stringValue = (string) $a;
$boolTrue = (bool) $a;
var_dump($boolTrue);
var_dump($stringValue);
var_dump($intValue);

?>