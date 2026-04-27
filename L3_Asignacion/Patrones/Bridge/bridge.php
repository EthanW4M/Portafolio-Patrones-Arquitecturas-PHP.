<?php

/**
 * PATRON BRIDGE (Estructural — GoF)
 * Caso de uso: Sistema de reportes en distintos formatos.
 * ISO 27001: Separacion entre logica y presentacion evita
 * filtracion accidental de datos en formatos no seguros.
 */

declare(strict_types=1);

// ── IMPLEMENTACION ─────────────────────────────────────

interface Renderizador
{
    public function renderizar(string $titulo, string $contenido): string;
}

class RenderizadorTexto implements Renderizador
{
    public function renderizar(string $titulo, string $contenido): string
    {
        return "[TEXTO] {$titulo}: {$contenido}";
    }
}

class RenderizadorHTML implements Renderizador
{
    public function renderizar(string $titulo, string $contenido): string
    {
        return "<h1>{$titulo}</h1><p>{$contenido}</p>";
    }
}

// ── ABSTRACCION ────────────────────────────────────────

abstract class Reporte
{
    protected Renderizador $renderizador;

    public function __construct(Renderizador $renderizador)
    {
        $this->renderizador = $renderizador;
    }

    abstract public function generar(): string;
}

// ── ABSTRACCIONES REFINADAS ────────────────────────────

class ReporteVentas extends Reporte
{
    public function generar(): string
    {
        return $this->renderizador->renderizar(
            "Reporte de Ventas",
            "Total: 15,000 USD en el mes."
        );
    }
}

class ReporteUsuarios extends Reporte
{
    public function generar(): string
    {
        return $this->renderizador->renderizar(
            "Reporte de Usuarios",
            "Total registrados: 320 usuarios activos."
        );
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON BRIDGE                        " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$combinaciones = [
    new ReporteVentas(new RenderizadorTexto()),
    new ReporteVentas(new RenderizadorHTML()),
    new ReporteUsuarios(new RenderizadorTexto()),
    new ReporteUsuarios(new RenderizadorHTML()),
];

foreach ($combinaciones as $reporte) {
    echo PHP_EOL . "  " . $reporte->generar() . PHP_EOL;
}

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Bridge (Estructural — GoF)   " . PHP_EOL;
echo "   ISO 27001: Separacion de capas OK    " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;