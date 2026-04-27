<?php

/**
 * MODELO — Capa de Datos y Lógica de Negocio
 * Responsabilidad: Gestionar y proveer los datos de usuarios.
 * No sabe nada de cómo se mostrarán los datos.
 */

declare(strict_types=1);

class UserModel
{
    /**
     * @return array<int, array<string, int|string>>
     */
    public function obtenerTodos(): array
    {
        return [
            ['id' => 1, 'nombre' => 'Ana Pérez',    'rol' => 'Admin'],
            ['id' => 2, 'nombre' => 'Luis Gómez',   'rol' => 'Editor'],
            ['id' => 3, 'nombre' => 'María Torres', 'rol' => 'Lector'],
        ];
    }

    /**
     * @param array<int, array<string, int|string>> $usuarios
     * @param int $id
     * @return array<string, int|string>|null
     */
    public function buscarPorId(array $usuarios, int $id): ?array
    {
        foreach ($usuarios as $usuario) {
            if ($usuario['id'] === $id) {
                return $usuario;
            }
        }
        return null;
    }
}