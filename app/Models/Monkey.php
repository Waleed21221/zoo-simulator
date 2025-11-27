<?php
require_once __DIR__ . "/Animal.php";

class Monkey extends Animal
{
    public function __construct() {
        parent::__construct("Monkey","app/images/monkey.jpg");
    }

    protected function checkDeath() {
        if ($this->health < 30) $this->alive = false;
    }
}
