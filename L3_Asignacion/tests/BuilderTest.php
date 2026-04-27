<?php

/**
 * TEST — Patrón Builder
 * Arquitectura AAA (Arrange, Act, Assert)
 */

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Builder/builder.php';

class BuilderTest extends TestCase
{
    public function testQueryBasicaSinFiltros(): void
    {
        // Arrange
        $builder = new SQLQueryBuilder();

        // Act
        $query = $builder
            ->seleccionar('*')
            ->desde('usuarios')
            ->obtener()
            ->construir();

        // Assert
        $this->assertSame('SELECT * FROM usuarios;', $query);
    }

    public function testQueryConFiltroWhere(): void
    {
        // Arrange
        $builder = new SQLQueryBuilder();

        // Act
        $query = $builder
            ->seleccionar('id, nombre')
            ->desde('usuarios')
            ->donde('rol = Admin')
            ->obtener()
            ->construir();

        // Assert
        $this->assertSame('SELECT id, nombre FROM usuarios WHERE rol = Admin;', $query);
    }

    public function testQueryConLimite(): void
    {
        // Arrange
        $builder = new SQLQueryBuilder();

        // Act
        $query = $builder
            ->seleccionar('*')
            ->desde('productos')
            ->limite(5)
            ->obtener()
            ->construir();

        // Assert
        $this->assertSame('SELECT * FROM productos LIMIT 5;', $query);
    }

    public function testQueryCompleta(): void
    {
        // Arrange
        $builder = new SQLQueryBuilder();

        // Act
        $query = $builder
            ->seleccionar('id, nombre, rol')
            ->desde('usuarios')
            ->donde('rol = Admin')
            ->limite(10)
            ->obtener()
            ->construir();

        // Assert
        $this->assertSame(
            'SELECT id, nombre, rol FROM usuarios WHERE rol = Admin LIMIT 10;',
            $query
        );
    }
}