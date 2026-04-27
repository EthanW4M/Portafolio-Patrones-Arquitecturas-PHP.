<?php

/**
 * VISTA — Capa de Presentación
 * Responsabilidad: Mostrar los datos en consola (CLI).
 * No contiene lógica de negocio ni acceso a datos.
 */

declare(strict_types=1);

class UserView
{
    /**
     * @param array<int, array<string, int|string>> $usuarios
     */
    public function mostrarLista(array $usuarios): void
    {
        echo "════════════════════════════════════════" . PHP_EOL;
        echo "   SISTEMA DE USUARIOS — MVC            " . PHP_EOL;
        echo "════════════════════════════════════════" . PHP_EOL;
        echo PHP_EOL . "📋 Lista de usuarios registrados:" . PHP_EOL;
        echo "────────────────────────────────────────" . PHP_EOL;

        foreach ($usuarios as $u) {
            echo "  [ID: {$u['id']}] {$u['nombre']} — Rol: {$u['rol']}" . PHP_EOL;
        }
    }

    /**
     * @param array<string, int|string>|null $usuario
     * @param int $id
     */
    public function mostrarBusqueda(?array $usuario, int $id): void
    {
        echo PHP_EOL . "🔍 Buscando usuario con ID: {$id}" . PHP_EOL;
        echo "────────────────────────────────────────" . PHP_EOL;

        if ($usuario !== null) {
            echo "  ✅ Usuario encontrado:" . PHP_EOL;
            echo "     Nombre : {$usuario['nombre']}" . PHP_EOL;
            echo "     Rol    : {$usuario['rol']}" . PHP_EOL;
        } else {
            echo "  ⚠️  Usuario no encontrado." . PHP_EOL;
        }
    }

    public function mostrarPie(): void
    {
        echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
        echo "   Arquitectura: MVC                    " . PHP_EOL;
        echo "   ISO 27001: Separación de capas OK    " . PHP_EOL;
        echo "════════════════════════════════════════" . PHP_EOL;
    }
}