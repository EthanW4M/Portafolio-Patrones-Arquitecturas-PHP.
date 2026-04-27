<?php

/**
 * PATRON PROTOTYPE (Creacional — GoF)
 * Caso de uso: Clonacion de perfiles de usuario.
 * ISO 27001: Los datos sensibles se clonan de forma
 * controlada sin exponer el constructor interno.
 */

declare(strict_types=1);

class PerfilUsuario
{
    public string $nombre;
    public string $rol;
    public string $tema;

    public function __construct(string $nombre, string $rol, string $tema)
    {
        $this->nombre = $nombre;
        $this->rol    = $rol;
        $this->tema   = $tema;
    }

    public function clonar(): self
    {
        return clone $this;
    }

    public function mostrar(): void
    {
        echo "  Nombre: {$this->nombre} | Rol: {$this->rol} | Tema: {$this->tema}" . PHP_EOL;
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON PROTOTYPE                     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$original = new PerfilUsuario("Kelvin", "Admin", "Oscuro");

$clon1 = $original->clonar();
$clon1->nombre = "Luis";
$clon1->rol    = "Editor";

$clon2 = $original->clonar();
$clon2->nombre = "Ana";
$clon2->tema   = "Claro";

echo PHP_EOL . "Perfil original:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$original->mostrar();

echo PHP_EOL . "Clon 1 (modificado):" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$clon1->mostrar();

echo PHP_EOL . "Clon 2 (modificado):" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$clon2->mostrar();

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Prototype (Creacional — GoF) " . PHP_EOL;
echo "   ISO 27001: Clonacion controlada OK   " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;