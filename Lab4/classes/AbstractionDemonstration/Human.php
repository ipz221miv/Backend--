<?php
namespace classes\AbstractionDemonstration;

abstract class Human implements IHouseCleaning {
    protected float $height;
    protected float $weight;
    protected int $age;

    public function __construct($h, $w, $a)
    {
        $this->height = $h;
        $this->weight = $w;
        $this->age = $a;
    }

    public function birthOfChild() {
        $this->onChildBirth();
    }

    abstract protected function onChildBirth();
}
