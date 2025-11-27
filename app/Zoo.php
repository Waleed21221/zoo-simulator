<?php
require_once __DIR__ . "/Models/Monkey.php";
require_once __DIR__ . "/Models/Giraffe.php";
require_once __DIR__ . "/Models/Elephant.php";

class Zoo
{
    public $animals = [];
    public $time = 0;

    public function __construct()
    {
        for ($i = 0; $i < 5; $i++) {
            $this->animals[] = new Monkey();
            $this->animals[] = new Giraffe();
            $this->animals[] = new Elephant();
        }
    }

    public function passHour()
    {
        $this->time++;

        foreach ($this->animals as $animal) {
            $damage = rand(0, 20);
            $animal->applyDamage($damage);
        }
    }

    public function feed()
    {
        $m = rand(10, 25);
        $g = rand(10, 25);
        $e = rand(10, 25);

        foreach ($this->animals as $animal) {
            if ($animal instanceof Monkey) $animal->feed($m);
            if ($animal instanceof Giraffe) $animal->feed($g);
            if ($animal instanceof Elephant) $animal->feed($e);
        }
    }
}
