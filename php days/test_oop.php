<?php 

// class parent1 {
//     public $gender = "male \n";
//     private $name = "Mg Mg";

//     private function getName(){
//         return $this->name;
//     }

//     public function showName(){
//         return $this->getName();
//     }

// }

// $person1 = new parent1();

// echo $person1->gender ;
// echo $person1->showName();  "there are no class difference between private and protected but only in extends(inheritance). 


// class parent1 {
//         public $gender = "male \n";
//         private $name = "Mg Mg";
    
//         private function getName(){
//             return $this->name;
//         }
    
//         // public function showName(){
//         //     return $this->getName();
//         // }
    

//     }


//     class child1 extends parent1 {
//         private $name = "Htoo Htoo";

//         public function showName(){
//             return $this->getName();  "private can't access data using extends "
//         }
//     }
    
//     $child1 = new child1();
    
//     echo $child1->gender ;
//     echo $child1->showName();

class parent1 {
    public $gender = "male \n";
    protected $name = "Mg Mg";                                                                                      

    protected function getName(){
        return $this->name;
    }

    public function showName(){
        return $this->getName();
    }

}

"protected can access data using extends ";

class child1 extends parent1 {
    protected $name = "Htoo Htoo";
    
    // public function showName(){
    //     return $this->getName();  
    // }
}

$child1 = new child1();
echo $child1->gender ;
echo $child1->showName();


?>

