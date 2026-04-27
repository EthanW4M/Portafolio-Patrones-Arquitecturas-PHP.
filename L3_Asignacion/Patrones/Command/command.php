<?php

/**
 * PATRON COMMAND (Comportamiento — GoF)
 * Caso de uso: Sistema de acciones con soporte de deshacer.
 * ISO 27001: Toda accion queda registrada y es reversible,
 * garantizando trazabilidad y recuperacion ante errores.
 */

declare(strict_types=1);

interface Comando
{
    public function ejecutar(): void;
    public function deshacer(): void;
}

class Documento
{
    private string $contenido = '';

    public function agregar(string $texto): void
    {
        $this->contenido .= $texto;
    }

    public function eliminarUltimos(int $cantidad): void
    {
        $this->contenido = substr($this->contenido, 0, -$cantidad);
    }

    public function getContenido(): string
    {
        return $this->contenido;
    }
}

class ComandoEscribir implements Comando
{
    private Documento $documento;
    private string    $texto;

    public function __construct(Documento $documento, string $texto)
    {
        $this->documento = $documento;
        $this->texto     = $texto;
    }

    public function ejecutar(): void
    {
        $this->documento->agregar($this->texto);
    }

    public function deshacer(): void
    {
        $this->documento->eliminarUltimos(strlen($this->texto));
    }
}

class HistorialComandos
{
    /** @var Comando[] */
    private array $historial = [];

    public function ejecutar(Comando $comando): void
    {
        $comando->ejecutar();
        $this->historial[] = $comando;
    }

    public function deshacer(): void
    {
        $comando = array_pop($this->historial);
        if ($comando !== null) {
            $comando->deshacer();
        }
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON COMMAND                       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$doc      = new Documento();
$historial = new HistorialComandos();

$historial->ejecutar(new ComandoEscribir($doc, "Hola "));
$historial->ejecutar(new ComandoEscribir($doc, "Mundo"));
$historial->ejecutar(new ComandoEscribir($doc, "!"));

echo PHP_EOL . "Contenido actual:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $doc->getContenido() . PHP_EOL;

$historial->deshacer();
echo PHP_EOL . "Despues de deshacer:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $doc->getContenido() . PHP_EOL;

$historial->deshacer();
echo PHP_EOL . "Despues de deshacer x2:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $doc->getContenido() . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Command (Comportamiento)     " . PHP_EOL;
echo "   ISO 27001: Trazabilidad acciones OK  " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;