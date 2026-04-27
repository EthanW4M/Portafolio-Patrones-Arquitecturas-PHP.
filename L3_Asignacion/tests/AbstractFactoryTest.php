<?php

/**
 * TEST — Patrón Abstract Factory
 * Arquitectura AAA (Arrange, Act, Assert)
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/AbstractFactory/abstract_factory.php';

class AbstractFactoryTest extends TestCase
{
    public function testWindowsFactoryCreaBotonWindows(): void
    {
        // Arrange
        $factory = new WindowsFactory();

        // Act
        $boton = $factory->crearBoton();

        // Assert
        $this->assertInstanceOf(BotonWindows::class, $boton);
    }

    public function testWindowsFactoryCreaCheckboxWindows(): void
    {
        // Arrange
        $factory = new WindowsFactory();

        // Act
        $checkbox = $factory->crearCheckbox();

        // Assert
        $this->assertInstanceOf(CheckboxWindows::class, $checkbox);
    }

    public function testLinuxFactoryCreaBotonLinux(): void
    {
        // Arrange
        $factory = new LinuxFactory();

        // Act
        $boton = $factory->crearBoton();

        // Assert
        $this->assertInstanceOf(BotonLinux::class, $boton);
    }

    public function testLinuxFactoryCreaCheckboxLinux(): void
    {
        // Arrange
        $factory = new LinuxFactory();

        // Act
        $checkbox = $factory->crearCheckbox();

        // Assert
        $this->assertInstanceOf(CheckboxLinux::class, $checkbox);
    }
}