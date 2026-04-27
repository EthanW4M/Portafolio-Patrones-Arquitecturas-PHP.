<?php

/**
 * TEST — Patrón Singleton
 * Arquitectura AAA (Arrange, Act, Assert)
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Singleton/Singleton.php';

class SingletonTest extends TestCase
{
    public function testRetornaMismaInstancia(): void
    {
        // Arrange — no se necesita preparación adicional

        // Act
        $instancia1 = DatabaseConnection::obtenerInstancia();
        $instancia2 = DatabaseConnection::obtenerInstancia();

        // Assert
        $this->assertSame($instancia1, $instancia2);
    }

    public function testEstadoConectado(): void
    {
        // Arrange
        $conexion = DatabaseConnection::obtenerInstancia();

        // Act
        $estado = $conexion->getEstado();

        // Assert
        $this->assertSame('Conectado', $estado);
    }

    public function testTotalConexionesEsUno(): void
    {
        // Arrange
        $conexion = DatabaseConnection::obtenerInstancia();

        // Act
        $total = $conexion->getTotalConexiones();

        // Assert
        $this->assertSame(1, $total);
    }
}