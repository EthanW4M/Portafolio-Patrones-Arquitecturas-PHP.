<?php

/**
 * PATRON COMPOSITE (Estructural — GoF)
 * Caso de uso: Arbol de permisos del sistema.
 * ISO 27001: Gestion jerarquica de accesos y permisos
 * de forma uniforme e iterable.
 */

declare(strict_types=1);

interface Permiso
{
    public function mostrar(int $nivel): void;
}

class PermisoSimple implements Permiso
{
    private string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function mostrar(int $nivel): void
    {
        $indent = str_repeat("  ", $nivel);
        echo "{$indent}[+] {$this->nombre}" . PHP_EOL;
    }
}

class GrupoPermisos implements Permiso
{
    private string $nombre;
    /** @var Permiso[] */
    private array $hijos = [];

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function agregar(Permiso $permiso): void
    {
        $this->hijos[] = $permiso;
    }

    public function mostrar(int $nivel): void
    {
        $indent = str_repeat("  ", $nivel);
        echo "{$indent}[{$this->nombre}]" . PHP_EOL;

        foreach ($this->hijos as $hijo) {
            $hijo->mostrar($nivel + 1);
        }
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON COMPOSITE                     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;
echo PHP_EOL . "Arbol de permisos del sistema:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;

$admin = new GrupoPermisos("Admin");

$usuarios = new GrupoPermisos("Usuarios");
$usuarios->agregar(new PermisoSimple("Crear usuario"));
$usuarios->agregar(new PermisoSimple("Eliminar usuario"));

$reportes = new GrupoPermisos("Reportes");
$reportes->agregar(new PermisoSimple("Ver reportes"));
$reportes->agregar(new PermisoSimple("Exportar PDF"));

$admin->agregar($usuarios);
$admin->agregar($reportes);
$admin->agregar(new PermisoSimple("Acceso total al sistema"));

$admin->mostrar(0);

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Composite (Estructural — GoF)" . PHP_EOL;
echo "   ISO 27001: Gestion de accesos OK     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;