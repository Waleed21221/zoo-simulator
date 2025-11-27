<?php
require_once __DIR__ . "/Animal.php";

class Giraffe extends Animal
{
    public function __construct() {
        parent::__construct("Giraffe","app/images/girrafe.png");
    }

    protected function checkDeath() {
        if ($this->health < 50) $this->alive = false;
    }
}
