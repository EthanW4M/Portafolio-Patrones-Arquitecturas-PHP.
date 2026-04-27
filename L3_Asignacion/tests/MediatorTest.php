<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Mediator/mediator.php';

class MediatorTest extends TestCase
{
    public function testUsuarioEsInstanciaDeComponente(): void
    {
        // Arrange
        $sala = new SalaChat();

        // Act
        $usuario = new Usuario($sala, "Kelvin");

        // Assert
        $this->assertInstanceOf(Componente::class, $usuario);
    }

    public function testSalaChatEsInstanciaDeMediador(): void
    {
        // Arrange & Act
        $sala = new SalaChat();

        // Assert
        $this->assertInstanceOf(Mediador::class, $sala);
    }

    public function testNombreUsuarioEsCorrecto(): void
    {
        // Arrange
        $sala = new SalaChat();

        // Act
        $usuario = new Usuario($sala, "Ana");

        // Assert
        $this->assertSame("Ana", $usuario->nombre);
    }
}