<?php
namespace classes\InheritanceDemonstration;

class Programmer extends Human {
    private array $languages;
    private string $experience;

    public function __construct($h, $w, $a, $langs, $exp)
    {
        parent::__construct($h, $w, $a);
        $this->languages = $langs;
        $this->experience = $exp;
    }

    public function addLanguage($lang) { $this->languages[] = $lang; }
    public function getLanguages() { return $this->languages; }
    public function getExperience() { return $this->experience; }
}

