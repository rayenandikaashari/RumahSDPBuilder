<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class House {
    public $floors;
    public $windows;
    public $garage;
    public $garden;

    public function __construct($floors, $windows, $garage, $garden) {
        $this->floors = $floors;
        $this->windows = $windows;
        $this->garage = $garage;
        $this->garden = $garden;
    }

    public function getInfo() {
        return "Floors: {$this->floors}, Windows: {$this->windows}";
    }
}

$house = new House(2, 10, true, true);

echo $house->getInfo();