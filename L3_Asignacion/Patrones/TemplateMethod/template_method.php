<?php

/**
 * PATRON TEMPLATE METHOD (Comportamiento — GoF)
 * Caso de uso: Generador de reportes con pasos fijos.
 * ISO 27001: El esqueleto del proceso es inmutable,
 * garantizando que pasos criticos no sean omitidos.
 */

declare(strict_types=1);

abstract class GeneradorReporte
{
    final public function generar(): void
    {
        $this->abrirConexion();
        $this->obtenerDatos();
        $this->formatear();
        $this->cerrarConexion();
    }

    protected function abrirConexion(): void
    {
        echo "  [1] Abriendo conexion a la fuente de datos." . PHP_EOL;
    }

    abstract protected function obtenerDatos(): void;
    abstract protected function formatear(): void;

    protected function cerrarConexion(): void
    {
        echo "  [4] Cerrando conexion." . PHP_EOL;
    }
}

class ReportePDF extends GeneradorReporte
{
    protected function obtenerDatos(): void
    {
        echo "  [2] Obteniendo datos para PDF." . PHP_EOL;
    }

    protected function formatear(): void
    {
        echo "  [3] Formateando en PDF con encabezado y pie de pagina." . PHP_EOL;
    }
}

class ReporteCSV extends GeneradorReporte
{
    protected function obtenerDatos(): void
    {
        echo "  [2] Obteniendo datos para CSV." . PHP_EOL;
    }

    protected function formatear(): void
    {
        echo "  [3] Formateando en CSV separado por comas." . PHP_EOL;
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON TEMPLATE METHOD               " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

echo PHP_EOL . "Generando reporte PDF:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
(new ReportePDF())->generar();

echo PHP_EOL . "Generando reporte CSV:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
(new ReporteCSV())->generar();

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Template Method              " . PHP_EOL;
echo "   ISO 27001: Proceso inmutable OK      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;