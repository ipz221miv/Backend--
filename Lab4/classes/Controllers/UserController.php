<?php
namespace classes\Controllers;

use classes\Models\UserModel;

class UserController {
    protected UserModel $UserModel;

    public function __construct(UserModel $UserModel)
    {
        $this->UserModel = $UserModel;
    }

    public function changeNameAndSurname($Name, $Surname): void
    {
        if (strlen($Name) === 0 || strlen($Surname) === 0) {
            error_log("Ім'я та прізвище не можуть бути порожні");
            return;
        }

        $this->UserModel->Name = $Name;
        $this->UserModel->Surname = $Surname;
    }
}
