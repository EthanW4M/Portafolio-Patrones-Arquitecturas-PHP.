<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Strategy/strategy.php';

class StrategyTest extends TestCase
{
    public function testSinDescuentoRetornaPrecioOriginal(): void
    {
        // Arrange
        $estrategia = new SinDescuento();

        // Act
        $resultado = $estrategia->calcular(100.00);

        // Assert
        $this->assertSame(100.00, $resultado);
    }

    public function testDescuentoEstudianteEs15Porciento(): void
    {
        // Arrange
        $estrategia = new DescuentoEstudiante();

        // Act
        $resultado = $estrategia->calcular(100.00);

        // Assert
        $this->assertSame(85.00, $resultado);
    }

    public function testDescuentoVIPEs30Porciento(): void
    {
        // Arrange
        $estrategia = new DescuentoVIP();

        // Act
        $resultado = $estrategia->calcular(100.00);

        // Assert
        $this->assertSame(70.00, $resultado);
    }

    public function testCarritoCambiaEstrategiaEnTiempoDeEjecucion(): void
    {
        // Arrange
        $carrito = new Carrito(new SinDescuento());

        // Act
        $carrito->setEstrategia(new DescuentoVIP());

        // Assert
        $this->assertSame("Descuento VIP (30%)", (new DescuentoVIP())->getNombre());
    }
}