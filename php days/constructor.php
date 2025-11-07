
<?php

class craft {
    public $model;
    public $type;
    public $made;  

    public function __destruct(){
        echo "all of craft are lasted generation";
    }

    public function startEngine(){
        echo "engine is starting \n" ;
    }

    public function __construct($model,$type,$made){
        echo "this plane is $model, $type type and made in $made \n ";
    }
    
    public function endEngine(){
        echo "engine is ended \n";
    }
}

$aircraft = new craft("f18","fighter","USA");
// $aircraft = new craft("f22","fighter","USA");

// $aircraft->startEngine();
// $aircraft->endEngine();

echo $aircraft->startEngine();

?>