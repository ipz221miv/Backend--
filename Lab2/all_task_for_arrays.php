<?php
echo "<h3>Завдання 1</h3>";

function countRepeats($array) {
    $counts = [];

    foreach ($array as $item) {
        if (!isset($counts[$item])) {
            $counts[$item] = 1;
        } else {
            $counts[$item]++;
        }
    }

    foreach ($counts as $key => $value) {
        if ($value > 1) {
            echo "Елемент $key повторюється $value рази <br>";
        }
    }
}

countRepeats([2, 3, 5, 3, 8, 5, 5]);


echo "<hr><h3>Завдання 2</h3>";

function generatePetName($syllables) {
    $vowels = ['а', 'о', 'у', 'е', 'и', 'і'];
    $consonants = ['б', 'в', 'г', 'д', 'к', 'л', 'м', 'н', 'п', 'р', 'с', 'т'];

    $name = '';

    for ($i = 0; $i < $syllables; $i++) {
        $name .= $consonants[array_rand($consonants)];
        $name .= $vowels[array_rand($vowels)];
    }

    return ucfirst($name);
}

echo "Згенероване імʼя тваринки: " . generatePetName(3);


echo "<hr><h3>Завдання 3</h3>";

function createArray() {
    $length = rand(3, 7);
    $array = [];

    for ($i = 0; $i < $length; $i++) {
        $array[] = rand(10, 20);
    }

    return $array;
}
function joinUniqueAndSort($arr1, $arr2) {
    $merged = array_merge($arr1, $arr2);
    $unique = array_unique($merged);
    sort($unique);

    return $unique;
}

$array1 = createArray();
$array2 = createArray();

echo "Масив 1: " . implode(", ", $array1) . "<br>";
echo "Масив 2: " . implode(", ", $array2) . "<br>";

$result = joinUniqueAndSort($array1, $array2);
echo "Відсортований унікальний масив: " . implode(", ", $result);


echo "<hr><h3>Завдання 4</h3>";

function sortUsers($array, $type) {
    if ($type === 'name') {
        ksort($array);
    } elseif ($type === 'age') {
        asort($array);
    } else {
        echo "Невірний параметр сортування<br>";
        return;
    }

    foreach ($array as $name => $age) {
        echo "$name — $age років<br>";
    }
}

$users = [
    "Alex" => 20,
    "Maryna" => 18,
    "Yura" => 19,
    "Nicolas" => 27
];

echo "<b>Сортування за іменами:</b><br>";
sortUsers($users, 'name');

echo "<br><b>Сортування за віком:</b><br>";
sortUsers($users, 'age');
