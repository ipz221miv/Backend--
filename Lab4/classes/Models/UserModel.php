<?php
namespace classes\Models;

class UserModel {
    public string $Name;
    public string $Surname;
    protected string $Email;

    public function __construct($Name, $Surname, $Email)
    {
        $this->Name = $Name;
        $this->Surname = $Surname;
        $this->Email = $Email;
    }
}
