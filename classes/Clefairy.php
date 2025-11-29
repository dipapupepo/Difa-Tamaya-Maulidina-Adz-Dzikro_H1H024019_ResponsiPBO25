<?php
require_once "Pokemon.php";

class Clefairy extends Pokemon {

    public function train($jenis, $intensitas) {
        $beforeLevel = $this->level;
        $beforeHP = $this->hp;

        if ($jenis === "Attack") {
            $this->level += 1;
            $this->hp += $intensitas * 2;
        } 
        elseif ($jenis === "Defense") {
            $this->hp += $intensitas * 3;
        } 
        elseif ($jenis === "Magic") {
            $this->level += 2;
            $this->hp += $intensitas * 1;
        }

        return [
            "beforeLevel" => $beforeLevel,
            "afterLevel" => $this->level,
            "beforeHP" => $beforeHP,
            "afterHP" => $this->hp
        ];
    }
}
