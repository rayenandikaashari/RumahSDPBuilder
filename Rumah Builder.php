<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

class House {
    private $floors;
    private $windows;
    private $garage;
    private $garden;

    public function __construct(HouseBuilder $builder) {
        $this->floors = $builder->floors;
        $this->windows = $builder->windows;
        $this->garage = $builder->garage;
        $this->garden = $builder->garden;
    }

    public function getInfo() {
        return "Floors: {$this->floors}, Windows: {$this->windows}";
    }
}

class HouseBuilder {
    public $floors = 0;
    public $windows = 0;
    public $garage = false;
    public $garden = false;

    public function setFloors($floors) {
        $this->floors = $floors;
        return $this;
    }

    public function setWindows($windows) {
        $this->windows = $windows;
        return $this;
    }

    public function setGarage($garage) {
        $this->garage = $garage;
        return $this;
    }

    public function setGarden($garden) {
        $this->garden = $garden;
        return $this;
    }

    public function build() {
        return new House($this);
    }
}

$house = (new HouseBuilder())
            ->setFloors(2)
            ->setWindows(10)
            ->setGarage(true)
            ->setGarden(true)
            ->build();

echo $house->getInfo();