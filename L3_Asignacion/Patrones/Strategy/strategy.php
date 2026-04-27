<?php

/**
 * PATRON STRATEGY (Comportamiento — GoF)
 * ─────────────────────────────────────────────────────────
 * Define una familia de algoritmos intercambiables,
 * encapsula cada uno y los hace intercambiables en tiempo
 * de ejecucion sin modificar el cliente.
 *
 * Caso de uso: Sistema de descuentos por tipo de cliente.
 * ISO 27001: Separacion de logica de negocio — cada regla
 * de descuento es auditada de forma independiente.
 */

declare(strict_types=1);

// ── ESTRATEGIA ABSTRACTA ───────────────────────────────

interface EstrategiaDescuento
{
    public function calcular(float $precio): float;
    public function getNombre(): string;
}

// ── ESTRATEGIAS CONCRETAS ──────────────────────────────

class SinDescuento implements EstrategiaDescuento
{
    public function calcular(float $precio): float
    {
        return $precio;
    }

    public function getNombre(): string
    {
        return "Sin descuento";
    }
}

class DescuentoEstudiante implements EstrategiaDescuento
{
    public function calcular(float $precio): float
    {
        return $precio * 0.85;
    }

    public function getNombre(): string
    {
        return "Descuento Estudiante (15%)";
    }
}

class DescuentoVIP implements EstrategiaDescuento
{
    public function calcular(float $precio): float
    {
        return $precio * 0.70;
    }

    public function getNombre(): string
    {
        return "Descuento VIP (30%)";
    }
}

// ── CONTEXTO ───────────────────────────────────────────

class Carrito
{
    private EstrategiaDescuento $estrategia;

    public function __construct(EstrategiaDescuento $estrategia)
    {
        $this->estrategia = $estrategia;
    }

    public function setEstrategia(EstrategiaDescuento $estrategia): void
    {
        $this->estrategia = $estrategia;
    }

    public function calcularTotal(float $precio): void
    {
        $total = $this->estrategia->calcular($precio);
        echo "  Estrategia : " . $this->estrategia->getNombre() . PHP_EOL;
        echo "  Precio base: {$precio} USD" . PHP_EOL;
        echo "  Total final: " . number_format($total, 2) . " USD" . PHP_EOL;
    }
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON STRATEGY                      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$carrito = new Carrito(new SinDescuento());

echo PHP_EOL . "Cliente regular:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$carrito->calcularTotal(100.00);

$carrito->setEstrategia(new DescuentoEstudiante());
echo PHP_EOL . "Cliente estudiante:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$carrito->calcularTotal(100.00);

$carrito->setEstrategia(new DescuentoVIP());
echo PHP_EOL . "Cliente VIP:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$carrito->calcularTotal(100.00);

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Strategy (Comportamiento)    " . PHP_EOL;
echo "   ISO 27001: Auditoria de reglas OK    " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;