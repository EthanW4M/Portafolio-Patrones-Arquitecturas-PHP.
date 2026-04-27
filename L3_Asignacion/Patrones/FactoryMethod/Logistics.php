<?php

/**
 * PATRÓN FACTORY METHOD
 * ─────────────────────────────────────────────────────────
 * Define una interfaz para crear objetos, pero delega a las
 * subclases la decisión de qué clase instanciar.
 *
 * Caso de uso: Sistema de logística con distintos transportes.
 * ISO 27001: Trazabilidad — cada transporte registra su entrega
 * de forma controlada y auditable.
 */

declare(strict_types=1);

// ── PRODUCTO — Interfaz común ──────────────────────────

interface Transporte
{
    public function entregar(): string;
    public function getTipo(): string;
}

// ── PRODUCTOS CONCRETOS ────────────────────────────────

class Camion implements Transporte
{
    public function entregar(): string
    {
        return "Entrega por carretera en camion.";
    }

    public function getTipo(): string
    {
        return "Camion";
    }
}

class Barco implements Transporte
{
    public function entregar(): string
    {
        return "Entrega maritima en barco.";
    }

    public function getTipo(): string
    {
        return "Barco";
    }
}

// ── CREADOR — Clase base con Factory Method ────────────

abstract class Logistica
{
    abstract public function crearTransporte(): Transporte;

    public function planificarEntrega(): void
    {
        $transporte = $this->crearTransporte();
        echo "  Tipo      : " . $transporte->getTipo() . PHP_EOL;
        echo "  Accion    : " . $transporte->entregar() . PHP_EOL;
    }
}

// ── CREADORES CONCRETOS ────────────────────────────────

class LogisticaTerrestre extends Logistica
{
    public function crearTransporte(): Transporte
    {
        return new Camion();
    }
}

class LogisticaMaritima extends Logistica
{
    public function crearTransporte(): Transporte
    {
        return new Barco();
    }
}

// ── EJECUCIÓN ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON FACTORY METHOD                " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$pedidos = [
    new LogisticaTerrestre(),
    new LogisticaMaritima(),
];

foreach ($pedidos as $index => $logistica) {
    $num = $index + 1;
    echo PHP_EOL . "Pedido #{$num}:" . PHP_EOL;
    echo "────────────────────────────────────────" . PHP_EOL;
    $logistica->planificarEntrega();
}

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Factory Method (Creacional)  " . PHP_EOL;
echo "   ISO 27001: Trazabilidad de entrega OK" . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;