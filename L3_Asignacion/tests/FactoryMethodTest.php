<?php

/**
 * TEST — Patrón Factory Method
 * Arquitectura AAA (Arrange, Act, Assert)
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/FactoryMethod/Logistics.php';

class FactoryMethodTest extends TestCase
{
    public function testLogisticaTerrestreCreaCamion(): void
    {
        // Arrange
        $logistica = new LogisticaTerrestre();

        // Act
        $transporte = $logistica->crearTransporte();

        // Assert
        $this->assertInstanceOf(Camion::class, $transporte);
    }

    public function testLogisticaMaritimaCreaBArco(): void
    {
        // Arrange
        $logistica = new LogisticaMaritima();

        // Act
        $transporte = $logistica->crearTransporte();

        // Assert
        $this->assertInstanceOf(Barco::class, $transporte);
    }

    public function testCamionRetornaTipoCorrect(): void
    {
        // Arrange
        $camion = new Camion();

        // Act
        $tipo = $camion->getTipo();

        // Assert
        $this->assertSame('Camion', $tipo);
    }

    public function testBarcoRetornaTipoCorrecto(): void
    {
        // Arrange
        $barco = new Barco();

        // Act
        $tipo = $barco->getTipo();

        // Assert
        $this->assertSame('Barco', $tipo);
    }
}