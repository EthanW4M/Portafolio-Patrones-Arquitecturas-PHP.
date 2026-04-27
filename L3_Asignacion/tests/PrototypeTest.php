<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Prototype/prototype.php';

class PrototypeTest extends TestCase
{
    public function testClonNoEsLaMismaInstancia(): void
    {
        // Arrange
        $original = new PerfilUsuario("Kelvin", "Admin", "Oscuro");

        // Act
        $clon = $original->clonar();

        // Assert
        $this->assertNotSame($original, $clon);
    }

    public function testClonTieneMismosDatosIniciales(): void
    {
        // Arrange
        $original = new PerfilUsuario("Kelvin", "Admin", "Oscuro");

        // Act
        $clon = $original->clonar();

        // Assert
        $this->assertSame($original->nombre, $clon->nombre);
        $this->assertSame($original->rol, $clon->rol);
    }

    public function testModificarClonNoAfectaOriginal(): void
    {
        // Arrange
        $original = new PerfilUsuario("Kelvin", "Admin", "Oscuro");
        $clon     = $original->clonar();

        // Act
        $clon->nombre = "Luis";

        // Assert
        $this->assertSame("Kelvin", $original->nombre);
        $this->assertSame("Luis", $clon->nombre);
    }
}