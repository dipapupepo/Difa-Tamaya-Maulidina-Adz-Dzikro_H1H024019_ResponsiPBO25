<?php
class Pokemon {
    protected $name;
    protected $type;
    protected $level;
    protected $hp;

    public function __construct($name, $type, $level, $hp) {
        $this->name = $name;
        $this->type = $type;
        $this->level = $level;
        $this->hp = $hp;
    }

    public function getInfo() {
        return [
            "name" => $this->name,
            "type" => $this->type,
            "level" => $this->level,
            "hp" => $this->hp
        ];
    }

    public function specialMove() {
        if ($this->type == "Fairy") return "Moonlight Healing – Memulihkan HP perlahan.";
        return "Basic Skill";
    }
}
