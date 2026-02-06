<?php
namespace classes\InheritanceDemonstration;

class Human {
    protected float $height;
    protected float $weight;
    protected int $age;

    public function __construct($height, $weight, $age)
    {
        $this->height = $height;
        $this->weight = $weight;
        $this->age = $age;
    }

    public function setHeight($h) { $this->height = $h; }
    public function setWeight($w) { $this->weight = $w; }
    public function setAge($a) { $this->age = $a; }

    public function getHeight() { return $this->height; }
    public function getWeight() { return $this->weight; }
    public function getAge() { return $this->age; }
}

