<?php
abstract class Animal
{
    public $health;
    public $alive = true;
    public $type;
    public $image;

    public function __construct($type, $image)
    {
        $this->health = 100.0;
        $this->type = $type;
        $this->image = $image;
    }

    public function applyDamage($percent)
    {
        if (!$this->alive) return;

        $damage = $this->health * ($percent / 100);
        $this->health -= $damage;

        if ($this->health < 0) $this->health = 0;

        $this->checkDeath();
    }

    public function feed($percent)
    {
        if (!$this->alive) return;

        $inc = $this->health * ($percent / 100);
        $this->health += $inc;

        if ($this->health > 100) $this->health = 100;

        $this->checkDeath();
    }

    abstract protected function checkDeath();
}
