<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Result/result_pattern.php';

class ResultTest extends TestCase
{
    public function testRegistroExitosoConDatosValidos(): void
    {
        // Arrange
        $service = new UserService();

        // Act
        $resultado = $service->registrar("kelvin@unefa.edu.ve", "segura123");

        // Assert
        $this->assertTrue($resultado->esExitoso());
    }

    public function testRegistroFallaConEmailInvalido(): void
    {
        // Arrange
        $service = new UserService();

        // Act
        $resultado = $service->registrar("email-invalido", "segura123");

        // Assert
        $this->assertFalse($resultado->esExitoso());
        $this->assertStringContainsString("Email invalido", $resultado->getError());
    }

    public function testRegistroFallaConPasswordCorto(): void
    {
        // Arrange
        $service = new UserService();

        // Act
        $resultado = $service->registrar("kelvin@unefa.edu.ve", "123");

        // Assert
        $this->assertFalse($resultado->esExitoso());
        $this->assertStringContainsString("Password muy corto", $resultado->getError());
    }

    public function testResultadoExitosoTieneValor(): void
    {
        // Arrange
        $service = new UserService();

        // Act
        $resultado = $service->registrar("kelvin@unefa.edu.ve", "segura123");

        // Assert
        $this->assertStringContainsString("kelvin@unefa.edu.ve", $resultado->getValor());
    }
}