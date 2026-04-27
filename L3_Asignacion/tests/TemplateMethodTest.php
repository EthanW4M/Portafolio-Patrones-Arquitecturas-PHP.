<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/TemplateMethod/template_method.php';

class TemplateMethodTest extends TestCase
{
    public function testReportePDFEsInstanciaDeGenerador(): void
    {
        // Arrange & Act
        $reporte = new ReportePDF();

        // Assert
        $this->assertInstanceOf(GeneradorReporte::class, $reporte);
    }

    public function testReporteCSVEsInstanciaDeGenerador(): void
    {
        // Arrange & Act
        $reporte = new ReporteCSV();

        // Assert
        $this->assertInstanceOf(GeneradorReporte::class, $reporte);
    }

    public function testGenerarNoLanzaExcepcion(): void
    {
        // Arrange
        $reporte = new ReportePDF();

        // Act & Assert
        $this->expectNotToPerformAssertions();
        ob_start();
        $reporte->generar();
        ob_end_clean();
    }
}