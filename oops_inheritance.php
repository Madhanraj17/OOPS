<?php
class madhan {
    public $age;
    public $bloodgroup;

    public function __construct($age, $bloodgroup){
    $this->age = $age;
    $this->bloodgroup = $bloodgroup;
    }

        public function get_type()
        {
            echo "Age: " . $this->age ."<br>";
            echo "Bloodgroup: " . $this->bloodgroup ."<br>";
        }
    
}

$madhan1 = new madhan("21", "B+ve");

$madhan1->get_type();


//inheritance method to use family bloodgroup collection.

class Family
{
    public $name;
    public $age;
    public $bloodgroup;

    public function __construct($name, $age, $bloodgroup){
        $this->name = "$name";
        $this->age = "$age";
        $this->bloodgroup = "$bloodgroup";
    }

    public function intro()
    {
        echo "my name is $this->name and my age is $this->age and my bloodgroup is $this->bloodgroup.<br>";
        
    }
}


class mandy extends Family{

public function message(){
    echo "I am the third borned son for our parents. <br>";

}
}

$madhan = new mandy("MadhanRaj", "21", "B+ve");
$madhan->intro();
$madhan->message();





//protected within class 

class Palam {
  public $name;
  public $color;
  
  public function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color; 
  }
  protected function beam() {
    echo "The fruit is $this->name and the color is $this->color."; 
  }
}

class Apple extends Palam {
  public function message() {
    echo "Am I a fruit or a berry?.<br>";
    // Call protected function from within derived class - OK 
    $this -> beam();
  }
}
$strawberry = new Apple("Strawberry", "red");  // OK. __construct() is public
$strawberry->message();  
 
?>