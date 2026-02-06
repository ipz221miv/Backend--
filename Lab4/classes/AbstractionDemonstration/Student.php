<?php
namespace classes\AbstractionDemonstration;

class Student extends Human {
    protected function onChildBirth() {
        echo "Вітаємо студента з народженням дитини!\n";
    }

    public function cleanRoom() {
        echo "Студент прибирає кімнату\n";
    }

    public function cleanKitchen() {
        echo "Студент прибирає кухню\n";
    }
}

