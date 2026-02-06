<?php
namespace classes\AbstractionDemonstration;

class Programmer extends Human {
    protected function onChildBirth() {
        echo "Вітаємо розробника з народженням дитини!\n";
    }

    public function cleanRoom() {
        echo "Розробник прибирає кімнату\n";
    }

    public function cleanKitchen() {
        echo "Розробник прибирає кухню\n";
    }
}
