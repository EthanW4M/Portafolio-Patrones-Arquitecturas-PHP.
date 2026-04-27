<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Facade/facade.php';

class FacadeTest extends TestCase
{
    public function testFacadeEsInstanciable(): void
    {
        // Arrange & Act
        $facade = new PedidoFacade();

        // Assert
        $this->assertInstanceOf(PedidoFacade::class, $facade);
    }

    public function testRealizarPedidoNoLanzaExcepcion(): void
    {
        // Arrange
        $facade = new PedidoFacade();

        // Act & Assert
        $this->expectNotToPerformAssertions();
        ob_start();
        $facade->realizarPedido("Laptop", 850.00);
        ob_end_clean();
    }

    public function testRealizarPedidoConProductoDistinto(): void
    {
        // Arrange
        $facade = new PedidoFacade();

        // Act & Assert
        $this->expectNotToPerformAssertions();
        ob_start();
        $facade->realizarPedido("Mouse", 25.00);
        ob_end_clean();
    }
}