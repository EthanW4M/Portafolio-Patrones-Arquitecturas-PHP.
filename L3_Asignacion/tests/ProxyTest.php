<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Proxy/proxy.php';

class ProxyTest extends TestCase
{
    public function testUsuarioAutorizadoObtienReporte(): void
    {
        // Arrange
        $proxy = new ProxyReporte();

        // Act
        $resultado = $proxy->generarReporte("admin");

        // Assert
        $this->assertStringContainsString("Reporte confidencial", $resultado);
    }

    public function testUsuarioNoAutorizadoEsDenegado(): void
    {
        // Arrange
        $proxy = new ProxyReporte();

        // Act
        $resultado = $proxy->generarReporte("invitado");

        // Assert
        $this->assertStringContainsString("ACCESO DENEGADO", $resultado);
    }

    public function testSupervisorEstaAutorizado(): void
    {
        // Arrange
        $proxy = new ProxyReporte();

        // Act
        $resultado = $proxy->generarReporte("supervisor");

        // Assert
        $this->assertStringContainsString("Reporte confidencial", $resultado);
    }
}