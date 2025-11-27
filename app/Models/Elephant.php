<?php
require_once __DIR__ . "/Animal.php";

class Elephant extends Animal
{
    public $cannotWalk = false;
    public $hoursBelow70 = 0;

    public function __construct() {
        parent::__construct("Elephant","app/images/elephant.jpg");
    }

    protected function checkDeath()
    {
        if ($this->health < 70) {
            $this->cannotWalk = true;
            $this->hoursBelow70++;
        } else {
            $this->cannotWalk = false;
            $this->hoursBelow70 = 0;
        }

        if ($this->hoursBelow70 >= 2) {
            $this->alive = false;
        }
    }
}
