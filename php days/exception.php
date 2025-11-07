<?php

// throw  သတ်မှတ်
// try စမ်းသပ်
// catch အဖြေပြန်ပေး

// function divide($num1,$num2){
//     if ($num2 == 0) {
//         throw new Exception("Division by Zero is not allowed");
//     }
//     return $num1 / $num2;
// }

// try{
//     echo divide(6,3);
// }catch(Exception $e){
//     echo "Error:".$e->getMessage();
//  }

//  function divide($num1,$num2){
//     if ($num2 == 0){
//         throw new Exception("zero is not allowed");
//     }
//     return $num1 / $num2;
// }
//     try{
//         echo divide(2,0);
//     }catch(Exception $e){
//         echo 'error :'. $e->getMessage();
//     }

// function product($num1,$num2){
//     if ($num2 == 0) {
//         throw new Exception("Product Zero is not allowed");
//     }
//     return $num1 * $num2;
// }try {
//     echo product(2,0);
// } catch (Exception $e) {
//     echo "Error :".$e->getMessage();
// }

// class 
// $obj = new MyClass();
// echo $obj;
// var_dump($obj);

// class User{
//     public $name;

//     public function __toString()
//     {
//         return $this->name;
//     }
// }

// $user = new User();
// $user->name = 'Mg Mg';
// echo $user;

    class Data {
        public $name;
        public $age;
    }
    $data = new Data();
    $data->name = "Han";
    $data->age = null;

    var_dump(isset($data->age));
    var_dump(empty($data->age));

    ?>