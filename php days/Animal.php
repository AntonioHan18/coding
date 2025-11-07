 <?php 
// senior define
interface Animal {
    public function eat();
    public function makeSound();
}

// junior one
class Dog implements Animal {
    public function eat(){
        echo "dog eat beef";
    }
    public function makeSound()
    {
        echo "dog bark wog wog";
    }
}

// junior one
class Cat implements Animal{
    public function eat()
    {
        echo 'cat eat ';
    }
    public function makeSound()
    {
        echo 'cat sound like meow meow';
    }
}

?>