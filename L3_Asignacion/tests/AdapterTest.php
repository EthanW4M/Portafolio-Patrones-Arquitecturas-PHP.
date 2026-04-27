<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Adapter/adapter.php';

class AdapterTest extends TestCase
{
    public function testAdapterImplementaPasarelaPago(): void
    {
        // Arrange
        $paypal  = new PayPalLegacy();

        // Act
        $adapter = new PayPalAdapter($paypal);

        // Assert
        $this->assertInstanceOf(PasarelaPago::class, $adapter);
    }

    public function testPagoRetornaMensajeCorrecto(): void
    {
        // Arrange
        $adapter = new PayPalAdapter(new PayPalLegacy());

        // Act
        $resultado = $adapter->pagar(150.00);

        // Assert
        $this->assertStringContainsString("PayPal", $resultado);
        $this->assertStringContainsString("150", $resultado);
    }

    public function testPagoConMontoDistinto(): void
    {
        // Arrange
        $adapter = new PayPalAdapter(new PayPalLegacy());

        // Act
        $resultado = $adapter->pagar(300.00);

        // Assert
        $this->assertStringContainsString("300", $resultado);
    }
}