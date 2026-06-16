<?php
class chair{
    public $name;
    public $color;

    function __construct($name, $color)
    {
        $this->name = "$name";
        $this->color = "$color";
    }

    function get_details()
    {
        echo "name : " .$this->name.". color : " . $this->color .".<br>";
    }
}

$nippon = new chair('Nippon', 'Red');
$nippon->get_details();

$anuj = new chair('Anuj', 'green');
$anuj->get_details();
?>