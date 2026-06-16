<?php
class mobile
{
    public $name;
    public $model_name;
    public $year;
    public $color;
    public $type;
    public $price;

    public function display()
    {
        echo "Mobile Name: ".$this->name."<br>";
        echo "Mobile model_name: ".$this->model_name."<br>";
        echo "Mobile year of manufator: ".$this->year."<br>";
        echo "Mobile color: ".$this->color."<br>";
        echo "Mobile type: ".$this->type."<br>";
        echo "Mobile price: ".$this->price."<br>";
    }
}

$mobile = new mobile();
$mobile->name ="Motorola";
$mobile->model_name = "moto g84 5g";
$mobile->year = "2023";
$mobile->color = "viva magenta";
$mobile->type = "5g varient";
$mobile->price = "20000";

$mobile->display();