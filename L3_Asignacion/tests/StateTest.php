<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/State/state.php';

class StateTest extends TestCase
{
    public function testEstadoInicialEsPendiente(): void
    {
        // Arrange & Act
        $orden = new Orden();

        // Assert
        $this->assertSame("Pendiente", $orden->getEstado());
    }

    public function testProcesarCambiaEstadoAEnProceso(): void
    {
        // Arrange
        $orden = new Orden();

        // Act
        $orden->procesar();

        // Assert
        $this->assertSame("En Proceso", $orden->getEstado());
    }

    public function testProcesarDosVecesCambiaACompletada(): void
    {
        // Arrange
        $orden = new Orden();

        // Act
        $orden->procesar();
        $orden->procesar();

        // Assert
        $this->assertSame("Completada", $orden->getEstado());
    }

    public function testCancelarDesdePendiente(): void
    {
        // Arrange
        $orden = new Orden();

        // Act
        $orden->cancelar();

        // Assert
        $this->assertSame("Cancelada", $orden->getEstado());
    }
}