<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'autoload.php';

use classes\Models\UserModel;
use classes\Controllers\UserController;
use classes\Views\UserView;
use classes\Figures\Circle;
use classes\Models\TextModel;
use classes\InheritanceDemonstration\Student;
use classes\InheritanceDemonstration\Programmer;
use classes\AbstractionDemonstration as Abs;


$user = new UserModel("Yura", "Koretskyii", "mail@gmail.com");
$controller = new UserController($user);
$controller->changeNameAndSurname("Andrii", "Shevchenko");
$view = new UserView($user);
$view->printNameAndSurname();


$circle = new Circle(2, 3, 10);
echo $circle . "<br>";


TextModel::writeFile("file1.txt", "Test text<br>");
echo TextModel::readFile("file1.txt");


$student = new Student(180, 70, 20, "КНУ", 2);
echo "<br>" . $student->getCourse();
$student->increaseCourse();
echo "<br>" . $student->getCourse();


$absStudent = new Abs\Student(180, 70, 20);
$absProgrammer = new Abs\Programmer(180, 80, 25);
$absStudent->birthOfChild();
$absProgrammer->birthOfChild();

