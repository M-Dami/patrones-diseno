<?php 
interface Character {
    public function atacar(): string;
}

class Rick implements Character {
    public function atacar(): string {
        return "Rick ataca con bate";
    }
}

class Morty implements Character {
    public function atacar(): string {
        return "Morty ataca con arma de plasma";
    }
}

abstract class ArmaDecorator implements Character {
    protected Character $personaje;

    public function __construct(Character $personaje) {
        $this->personaje = $personaje;
    }

    abstract public function atacar(): string;
}

class Espada extends ArmaDecorator {
    public function atacar(): string {
        return $this->personaje->atacar() . ", usa una Espada afilada";
    }
}

class Arco extends ArmaDecorator {
    public function atacar(): string {
        return $this->personaje->atacar() . ", dispara flechas desde lejos";
    }
}

class BastonMagico extends ArmaDecorator {
    public function atacar(): string {
        return $this->personaje->atacar() . ", canaliza poder con un Baston magico";
    }
}


$rick = new Rick();
$rickEspada = new Espada($rick);
echo $rickEspada->atacar() . PHP_EOL;

$morty = new Morty();
$mortyBaston = new BastonMagico($morty);
echo $mortyBaston->atacar() . PHP_EOL;

// Personaje con multiples armas
$rickEspadaArco = new Arco($rickEspada);
echo $rickEspadaArco->atacar() . PHP_EOL;


?>