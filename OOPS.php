<!DOCTYPE html>
<html>
<body>

<?php
class car {
  public $brand;
  public $model;

  function set_details($brand, $model) {
    $this->brand = $brand;
    $this->model = $model;
  }
  function get_details() {
    echo "Brand: " . $this->brand . ". Color: " . $this->model .".<br>";
  }
}

// Create an object brandd $apple from the Fruit class
$apple = new car();
$apple->set_details('serria', 'SUV');
$apple->get_details();

// Create an object brandd $banana from the Fruit class
$banana = new car();
$banana->set_details('Indica', 'mini suv');
$banana->get_details();

$serria = new car();
var_dump($serria instanceof car);

?>
 
</body>
</html>
