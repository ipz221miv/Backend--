<?php
namespace classes\Views;

use classes\Models\UserModel;

class UserView {
    protected UserModel $UserModel;

    public function __construct(UserModel $UserModel)
    {
        $this->UserModel = $UserModel;
    }

    public function printNameAndSurname(): void
    {
        echo $this->UserModel->Name . " " . $this->UserModel->Surname . "<br>";
    }
}
