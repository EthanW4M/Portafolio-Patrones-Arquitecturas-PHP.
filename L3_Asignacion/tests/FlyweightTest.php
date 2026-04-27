<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Flyweight/flyweight.php';

class FlyweightTest extends TestCase
{
    public function testReutilizaInstanciaExistente(): void
    {
        // Arrange
        $factory = new FlyweightFactory();

        // Act
        $fw1 = $factory->obtener("A", "Arial");
        $fw2 = $factory->obtener("A", "Arial");

        // Assert
        $this->assertSame($fw1, $fw2);
    }

    public function testCreaInstanciasDiferentesParaSimbolosDistintos(): void
    {
        // Arrange
        $factory = new FlyweightFactory();

        // Act
        $fw1 = $factory->obtener("A", "Arial");
        $fw2 = $factory->obtener("B", "Arial");

        // Assert
        $this->assertNotSame($fw1, $fw2);
    }

    public function testTotalCacheadosEsCorrecto(): void
    {
        // Arrange
        $factory = new FlyweightFactory();

        // Act
        $factory->obtener("A", "Arial");
        $factory->obtener("B", "Arial");
        $factory->obtener("A", "Arial");

        // Assert
        $this->assertSame(2, $factory->totalCacheados());
    }
}