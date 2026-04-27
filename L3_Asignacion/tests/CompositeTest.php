<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Composite/composite.php';

class CompositeTest extends TestCase
{
    public function testGrupoAceptaPermisosSimples(): void
    {
        // Arrange
        $grupo = new GrupoPermisos("Admin");

        // Act
        $grupo->agregar(new PermisoSimple("Crear usuario"));
        $grupo->agregar(new PermisoSimple("Eliminar usuario"));

        // Assert
        $this->assertInstanceOf(GrupoPermisos::class, $grupo);
    }

    public function testGrupoAceptaSubgrupos(): void
    {
        // Arrange
        $padre = new GrupoPermisos("Raiz");
        $hijo  = new GrupoPermisos("Subgrupo");

        // Act
        $hijo->agregar(new PermisoSimple("Ver reportes"));
        $padre->agregar($hijo);

        // Assert
        $this->assertInstanceOf(GrupoPermisos::class, $padre);
    }

    public function testPermisoSimpleEsInstanciaDePermiso(): void
    {
        // Arrange & Act
        $permiso = new PermisoSimple("Acceso total");

        // Assert
        $this->assertInstanceOf(Permiso::class, $permiso);
    }
}