<?php

/**
 * PATRÓN SINGLETON
 * ─────────────────────────────────────────────────────────
 * Garantiza que una clase tenga una única instancia durante
 * todo el ciclo de vida de la aplicación.
 *
 * Caso de uso: Simulación de conexión a base de datos.
 * ISO 27001: Control de acceso — un único punto de conexión
 * evita conexiones duplicadas o no autorizadas.
 */

declare(strict_types=1);

class DatabaseConnection
{
    private static ?DatabaseConnection $instancia = null;
    private int $totalConexiones = 0;
    private string $estado;

    private function __construct()
    {
        $this->estado = "Conectado";
        $this->totalConexiones++;
        echo "  🔌 Nueva conexión establecida." . PHP_EOL;
    }

    public static function obtenerInstancia(): self
    {
        if (self::$instancia === null) {
            self::$instancia = new self();
        }
        return self::$instancia;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getTotalConexiones(): int
    {
        return $this->totalConexiones;
    }

    private function __clone(): void {}
}

// ── EJECUCIÓN ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRÓN SINGLETON                     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL . PHP_EOL;

$conexion1 = DatabaseConnection::obtenerInstancia();
$conexion2 = DatabaseConnection::obtenerInstancia();
$conexion3 = DatabaseConnection::obtenerInstancia();

echo PHP_EOL . "🔍 Verificando instancias:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  ¿conexion1 === conexion2? " . ($conexion1 === $conexion2 ? "✅ SÍ — Misma instancia" : "❌ NO") . PHP_EOL;
echo "  ¿conexion2 === conexion3? " . ($conexion2 === $conexion3 ? "✅ SÍ — Misma instancia" : "❌ NO") . PHP_EOL;
echo "  Estado      : " . $conexion1->getEstado() . PHP_EOL;
echo "  Conexiones  : " . $conexion1->getTotalConexiones() . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patrón: Singleton (Creacional — GoF)  " . PHP_EOL;
echo "   ISO 27001: Control de acceso OK       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;