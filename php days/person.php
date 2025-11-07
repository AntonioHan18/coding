
<?php

// class person{
//     public $name = "zaw zaw";
//     public $age = "18";
//     public $gender = "male";

//     public function say(){
//         echo "hello world";
//     } 
// }

// $personOne = new person();
// $personOne->name;
// $personOne->age;
// $personOne->gender;
// $personOne->say();

// class person{
//     public $name;
//     public $age;
//     public $gender;

//     public function say(){
//         echo "my name is ".$this->name." my age is".$this->age."I am ".$this->gender;
//     } 
// }

// $personOne = new person();
// $personOne->name = "Zaw Zaw";
// $personOne->age = "19";
// $personOne->gender = "male";

// echo $personOne->name;
// echo $personOne->age;
// echo $personOne->gender;
// $personOne->say();

// class person{
//     public $name;
//     public $age;
//     public $gender;

//     public function say($name,$age,$gender){
//         echo "my name is $name my age is $age I am $gender";
//     } 
// }

// $personOne = new person();
// $personOne->say("zaw zaw","48","male");
// echo $personOne->name;
// echo $personOne->age;

class craft {
    // public $model;
    // public $type;
    // public $made;

    public function fly($model,$type,$made){
        echo "this plane is $model, $type type and made in $made";
    }
}

$aircraft = new craft();
$aircraft->fly("F15","F/A","USA");