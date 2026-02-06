<?php
namespace classes\InheritanceDemonstration;

class Student extends Human {
    private string $university;
    private int $course;

    public function __construct($h, $w, $a, $u, $c)
    {
        parent::__construct($h, $w, $a);
        $this->university = $u;
        $this->course = $c;
    }

    public function increaseCourse() { $this->course++; }
    public function getUniversity() { return $this->university; }
    public function getCourse() { return $this->course; }
}

