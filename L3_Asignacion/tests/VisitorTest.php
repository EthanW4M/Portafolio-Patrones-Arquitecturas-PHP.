<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Visitor/visitor.php';

class VisitorTest extends TestCase
{
    public function testImpuestoProductoEs16Porciento(): void
    {
        // Arrange
        $producto    = new Producto("Laptop", 100.00);
        $calculador  = new CalculadorImpuesto();

        // Act
        $impuesto = $calculador->visitarProducto($producto);

        // Assert
        $this->assertSame(16.0, $impuesto);
    }

    public function testImpuestoServicioEs8Porciento(): void
    {
        // Arrange
        $servicio   = new Servicio("Soporte", 100.00);
        $calculador = new CalculadorImpuesto();

        // Act
        $impuesto = $calculador->visitarServicio($servicio);

        // Assert
        $this->assertSame(8.0, $impuesto);
    }

    public function testAceptarDelegaAlVisitante(): void
    {
        // Arrange
        $producto   = new Producto("Mouse", 200.00);
        $calculador = new CalculadorImpuesto();

        // Act
        $impuesto = $producto->aceptar($calculador);

        // Assert
        $this->assertSame(32.0, $impuesto);
    }
}