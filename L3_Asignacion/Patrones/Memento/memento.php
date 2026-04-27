<?php

/**
 * PATRON MEMENTO (Comportamiento — GoF)
 * Caso de uso: Sistema de guardado de estado de un editor.
 * ISO 27001: Los estados guardados son inmutables y permiten
 * recuperacion ante fallos sin exponer datos internos.
 */

declare(strict_types=1);

class Memento
{
    private string $estado;

    public function __construct(string $estado)
    {
        $this->estado = $estado;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }
}

class Editor
{
    private string $contenido = '';

    public function escribir(string $texto): void
    {
        $this->contenido .= $texto;
    }

    public function guardar(): Memento
    {
        return new Memento($this->contenido);
    }

    public function restaurar(Memento $memento): void
    {
        $this->contenido = $memento->getEstado();
    }

    public function getContenido(): string
    {
        return $this->contenido;
    }
}

class Historial
{
    /** @var Memento[] */
    private array $estados = [];

    public function guardar(Memento $memento): void
    {
        $this->estados[] = $memento;
    }

    public function deshacer(): ?Memento
    {
        array_pop($this->estados);
        return end($this->estados) ?: null;
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON MEMENTO                       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$editor   = new Editor();
$historial = new Historial();

$editor->escribir("Hola ");
$historial->guardar($editor->guardar());

$editor->escribir("Mundo");
$historial->guardar($editor->guardar());

$editor->escribir("!!!");
$historial->guardar($editor->guardar());

echo PHP_EOL . "Estado actual:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $editor->getContenido() . PHP_EOL;

$memento = $historial->deshacer();
if ($memento !== null) {
    $editor->restaurar($memento);
}

echo PHP_EOL . "Despues de deshacer:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $editor->getContenido() . PHP_EOL;

$memento = $historial->deshacer();
if ($memento !== null) {
    $editor->restaurar($memento);
}

echo PHP_EOL . "Despues de deshacer x2:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $editor->getContenido() . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Memento (Comportamiento)     " . PHP_EOL;
echo "   ISO 27001: Recuperacion de estado OK " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;