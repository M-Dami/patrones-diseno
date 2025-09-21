<?php 
interface StrategySalida {
    public function show(string $mensaje): void;
}

class SalidaConsola implements StrategySalida {
    public function show(string $mensaje): void {
        echo "Consola: $mensaje\n";
    }
}

class SalidaJSON implements StrategySalida {
    public function show(string $mensaje): void {
        echo json_encode(["mensaje" => $mensaje], JSON_PRETTY_PRINT) . "\n";
    }
}

class SalidaTXT implements StrategySalida {
    private string $archivo;

    public function __construct(string $archivo = "mensaje.txt") {
        $this->archivo = $archivo;
    }

    public function show(string $mensaje): void {
        file_put_contents($this->archivo, "Mensaje: $mensaje\n", FILE_APPEND);
        echo "Mensaje guardado en archivo: {$this->archivo}; Mensaje: $mensaje\n";
    }
}

class ContextSalida {
    private StrategySalida $strategy;

    public function __construct(StrategySalida $strategy) {
        $this->strategy = $strategy;
    }

    public function setStrategy(StrategySalida $strategy): void {
        $this->strategy = $strategy;
    }

    public function show(string $mensaje): void {
        $this->strategy->show($mensaje);
    }
}

$contexto = new ContextSalida(new SalidaConsola());
$contexto->show("Mensaje desde consola");

$contexto->setStrategy(new SalidaJSON());
$contexto->show("Mensaje en formato JSON");

$contexto->setStrategy(new SalidaTXT());
$contexto->show("Mensaje guardado en TXT");


?>