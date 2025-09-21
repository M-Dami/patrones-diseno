<?php 
interface Archivo {
    public function open(): string;
}

class ArchivoWindows7 {
    private string $tipo;

    public function __construct(string $tipo) {
        $this->tipo = $tipo;
    }

    public function openCompatibility(): string {
        return "***Abrir archivo {$this->tipo} de Win7 con compatibilidad.";
    }
}


class ArchivoWindows10 implements Archivo {
    private string $tipo;

    public function __construct(string $tipo) {
        $this->tipo = $tipo;
    }

    public function open(): string {
        return "***Abrir archivo {$this->tipo} en Win10.";
    }
}


class AdapterWindows7a10 implements Archivo {
    private ArchivoWindows7 $archivoWindows7;

    public function __construct(ArchivoWindows7 $archivoWindows7) {
        $this->archivoWindows7 = $archivoWindows7;
    }

    public function open(): string {
        return $this->archivoWindows7->openCompatibility();
    }
}


// Archivo compatible con Windows 10
$archivo10 = new ArchivoWindows10("Word2020");
echo $archivo10->open() . PHP_EOL;

$archivo7 = new ArchivoWindows7("Excel2010");

// Abrir con el adaptador para que Windows 10 pueda abrirlo
$archivoAdaptado = new AdapterWindows7a10($archivo7);
echo $archivoAdaptado->open() . PHP_EOL;



?>