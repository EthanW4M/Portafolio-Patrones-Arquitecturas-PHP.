<?php

/**
 * PATRON STATE (Comportamiento — GoF)
 * Caso de uso: Ciclo de vida de una orden de compra.
 * ISO 27001: Cada estado define operaciones permitidas,
 * evitando transiciones no autorizadas en el flujo.
 */

declare(strict_types=1);

interface EstadoOrden
{
    public function procesar(Orden $orden): void;
    public function cancelar(Orden $orden): void;
    public function getNombre(): string;
}

class Orden
{
    private EstadoOrden $estado;

    public function __construct()
    {
        $this->estado = new EstadoPendiente();
    }

    public function setEstado(EstadoOrden $estado): void
    {
        $this->estado = $estado;
    }

    public function procesar(): void
    {
        $this->estado->procesar($this);
    }

    public function cancelar(): void
    {
        $this->estado->cancelar($this);
    }

    public function getEstado(): string
    {
        return $this->estado->getNombre();
    }
}

class EstadoPendiente implements EstadoOrden
{
    public function procesar(Orden $orden): void
    {
        echo "  Orden procesada. Pasando a En Proceso." . PHP_EOL;
        $orden->setEstado(new EstadoEnProceso());
    }

    public function cancelar(Orden $orden): void
    {
        echo "  Orden cancelada desde Pendiente." . PHP_EOL;
        $orden->setEstado(new EstadoCancelada());
    }

    public function getNombre(): string { return "Pendiente"; }
}

class EstadoEnProceso implements EstadoOrden
{
    public function procesar(Orden $orden): void
    {
        echo "  Orden completada. Pasando a Completada." . PHP_EOL;
        $orden->setEstado(new EstadoCompletada());
    }

    public function cancelar(Orden $orden): void
    {
        echo "  No se puede cancelar una orden en proceso." . PHP_EOL;
    }

    public function getNombre(): string { return "En Proceso"; }
}

class EstadoCompletada implements EstadoOrden
{
    public function procesar(Orden $orden): void
    {
        echo "  La orden ya esta completada." . PHP_EOL;
    }

    public function cancelar(Orden $orden): void
    {
        echo "  No se puede cancelar una orden completada." . PHP_EOL;
    }

    public function getNombre(): string { return "Completada"; }
}

class EstadoCancelada implements EstadoOrden
{
    public function procesar(Orden $orden): void
    {
        echo "  No se puede procesar una orden cancelada." . PHP_EOL;
    }

    public function cancelar(Orden $orden): void
    {
        echo "  La orden ya esta cancelada." . PHP_EOL;
    }

    public function getNombre(): string { return "Cancelada"; }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON STATE                         " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$orden = new Orden();

$pasos = [
    fn() => $orden->procesar(),
    fn() => $orden->procesar(),
    fn() => $orden->cancelar(),
];

foreach ($pasos as $paso) {
    echo PHP_EOL . "Estado actual: " . $orden->getEstado() . PHP_EOL;
    echo "────────────────────────────────────────" . PHP_EOL;
    $paso();
}

echo PHP_EOL . "Estado final: " . $orden->getEstado() . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: State (Comportamiento — GoF) " . PHP_EOL;
echo "   ISO 27001: Transiciones seguras OK   " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;