<?php

/**
 * ARQUITECTURA MONOLÍTICA
 * ─────────────────────────────────────────────────────────
 * Toda la lógica (datos, negocio y presentación) en un solo
 * archivo. No hay separación de capas ni módulos externos.
 *
 * Caso de uso: Sistema básico de gestión de usuarios (CLI).
 * Estándar de seguridad aplicado (ISO 27001):
 *   - Validación de entrada para evitar datos corruptos.
 *   - Ningún dato sensible se expone directamente.
 */

declare(strict_types=1);

// ─────────────────────────────────────────────────────────
// CAPA DE DATOS — Simula una base de datos en memoria
// ─────────────────────────────────────────────────────────

$usuarios = [
    ['id' => 1, 'nombre' => 'Ana Pérez',    'rol' => 'Admin'],
    ['id' => 2, 'nombre' => 'Luis Gómez',   'rol' => 'Editor'],
    ['id' => 3, 'nombre' => 'María Torres', 'rol' => 'Lector'],
];

// ─────────────────────────────────────────────────────────
// CAPA DE LÓGICA DE NEGOCIO — Funciones de procesamiento
// ─────────────────────────────────────────────────────────

/**
 * Busca un usuario por su ID.
 *
 * @param array<int, array<string, int|string>> $usuarios
 * @param int $id
 * @return array<string, int|string>|null
 */
function buscarUsuarioPorId(array $usuarios, int $id): ?array
{
    foreach ($usuarios as $usuario) {
        if ($usuario['id'] === $id) {
            return $usuario;
        }
    }
    return null;
}

/**
 * Valida que un ID sea un entero positivo.
 *
 * @param mixed $valor
 * @return bool
 */
function esIdValido(mixed $valor): bool
{
    return is_int($valor) && $valor > 0;
}

// ─────────────────────────────────────────────────────────
// CAPA DE PRESENTACIÓN — Salida por consola (CLI)
// ─────────────────────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   SISTEMA DE USUARIOS — MONOLITO       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

// Listar todos los usuarios
echo PHP_EOL . "📋 Lista de usuarios registrados:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;

foreach ($usuarios as $u) {
    echo "  [ID: {$u['id']}] {$u['nombre']} — Rol: {$u['rol']}" . PHP_EOL;
}

// Buscar un usuario específico
$idBuscado = 2;

echo PHP_EOL . "🔍 Buscando usuario con ID: {$idBuscado}" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;

if (!esIdValido($idBuscado)) {
    echo "  ❌ Error: ID inválido." . PHP_EOL;
} else {
    $resultado = buscarUsuarioPorId($usuarios, $idBuscado);

    if ($resultado !== null) {
        echo "  ✅ Usuario encontrado:" . PHP_EOL;
        echo "     Nombre : {$resultado['nombre']}" . PHP_EOL;
        echo "     Rol    : {$resultado['rol']}" . PHP_EOL;
    } else {
        echo "  ⚠️  Usuario no encontrado." . PHP_EOL;
    }
}

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Arquitectura: Monolítica             " . PHP_EOL;
echo "   ISO 27001: Validación de entrada OK  " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;