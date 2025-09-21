<?php 
enum Nivel: string {
    case Facil = 'facil';
    case Dificil = 'dificil';
}

interface Personaje {
    public function atacar();
    public function velocidad();
}

class Esqueleto implements Personaje {
    public function atacar() {
        return "Ataque Esqueleto: Tirar huesos";
    }

    public function velocidad() {
        return "Velocidad Esqueleto: 10 km/h";
    }
}

class Zombi implements Personaje {
    public function atacar() {
        return "Ataque Zombi: Moridida";
    }

    public function velocidad() {
        return "Velocidad Zombi: 5 km/h";
    }
}

abstract class PersonajeFactory {
    abstract public function createPersonaje(): Personaje;

    public function hacerAtacar(): string {
        $personaje = $this->createPersonaje();
        return $personaje->atacar();
    }

    public function obtenerVelocidad(): string {
        $personaje = $this->createPersonaje();
        return $personaje->velocidad();
    }
}

class EsqueletoFactory extends PersonajeFactory {
    public function createPersonaje(): Personaje {
        return new Esqueleto();
    }
}

class ZombiFactory extends PersonajeFactory {
    public function createPersonaje(): Personaje {
        return new Zombi();
    }
}

// Metodo para obtener el personaje segun el nivel.
function getPersonajeFactory(Nivel $nivel): PersonajeFactory {
    return match ($nivel) {
        Nivel::Facil => new EsqueletoFactory(),
        Nivel::Dificil => new ZombiFactory(),
    };
}

// Nivel facil
$nivel = Nivel::Facil;
$fabrica = getPersonajeFactory($nivel);

echo "Nivel del juego: {$nivel->value}" . PHP_EOL;
echo "El personaje creado es un: " . get_class($fabrica->createPersonaje()) . PHP_EOL;
echo $fabrica->hacerAtacar() . PHP_EOL;
echo $fabrica->obtenerVelocidad() . PHP_EOL;
echo "******************" . PHP_EOL;


// Nivel dificil
$nivel = Nivel::Dificil;
$fabrica = getPersonajeFactory($nivel);

echo "Nivel del juego: {$nivel->value}" . PHP_EOL;
echo "El personaje creado es un: " . get_class($fabrica->createPersonaje()) . PHP_EOL;
echo $fabrica->hacerAtacar() . PHP_EOL;
echo $fabrica->obtenerVelocidad() . PHP_EOL;
echo "******************" . PHP_EOL;

?>