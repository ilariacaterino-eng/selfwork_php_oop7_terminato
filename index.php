<?php
require('corsa.php');
require('furtivita.php');
require('missiliSpalla.php');
require('propulsoriVolo.php');
require('raggiRepulsori.php');
require('scudoEnergia.php');

class Ironman{
    public $attack;
    public $defence;
    public $move;
    public static $counter = 0;

    public function __construct(SuperioreDestra $_attack, SuperioreSinistra $_defence, Gambe $_move){
        $this->attack = $_attack;
        $this->defence = $_defence;
        $this->move = $_move;
        self::$counter++;
    }
    public function attacca(){
        $this->attack->attack();
    }
    public function difenditi(){
        $this->defence->defence();
    }
    public function muoviti(){
        $this->move->move();
    }
    public static function getCounter(){
        echo Ironman::$counter;
    }
}


$im1 = new Ironman(new MissiliSpalla, new Furtivita, new Corsa);
var_dump($im1);
$im1->getCounter();
$im1->attacca();

$esercito = [];
$attacchi = [new MissiliSpalla(), new RaggiRepulsori()];
$difese = [new ScudoEnergia(), new Furtivita()];
$movimenti = [new Corsa(), new PropulsoriVolo()];

for($i = 1; $i <=10; $i++){
    $esercito[] = new Ironman($attacchi[array_rand($attacchi)], $difese[array_rand($difese)], $movimenti[array_rand($movimenti)]
    );
}

Ironman::getCounter();
