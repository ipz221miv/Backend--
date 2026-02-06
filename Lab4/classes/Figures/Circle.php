<?php
namespace classes\Figures;

class Circle {
    private float $x;
    private float $y;
    private float $radius;

    public function __construct($x, $y, $radius)
    {
        $this->x = $x;
        $this->y = $y;
        $this->setRadius($radius);
    }

    public function __toString(): string
    {
        return "Коло з центром в ({$this->x}, {$this->y}) і радіусом {$this->radius}";
    }

    public function getX() { return $this->x; }
    public function getY() { return $this->y; }
    public function getRadius() { return $this->radius; }

    public function setRadius($radius): void
    {
        if ($radius <= 0) {
            error_log("Радіус повинен бути > 0");
            return;
        }
        $this->radius = $radius;
    }
}

