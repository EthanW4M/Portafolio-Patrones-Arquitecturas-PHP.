<?php

/**
 * PATRON PROXY (Estructural — GoF)
 * Caso de uso: Control de acceso a un servicio de reportes.
 * ISO 27001: El proxy actua como punto de control de acceso,
 * verificando permisos antes de ejecutar operaciones.
 */

declare(strict_types=1);

interface ServicioReporte
{
    public function generarReporte(string $usuario): string;
}

class ServicioReporteReal implements ServicioReporte
{
    public function generarReporte(string $usuario): string
    {
        return "Reporte confidencial generado para: {$usuario}";
    }
}

class ProxyReporte implements ServicioReporte
{
    private ServicioReporteReal $servicio;
    /** @var string[] */
    private array $usuariosAutorizados = ['admin', 'supervisor'];

    public function __construct()
    {
        $this->servicio = new ServicioReporteReal();
    }

    public function generarReporte(string $usuario): string
    {
        if (!in_array($usuario, $this->usuariosAutorizados, true)) {
            return "ACCESO DENEGADO: {$usuario} no tiene permisos.";
        }

        echo "  [Proxy] Acceso autorizado para: {$usuario}" . PHP_EOL;
        return $this->servicio->generarReporte($usuario);
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON PROXY                         " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$proxy = new ProxyReporte();

$usuarios = ['admin', 'invitado', 'supervisor'];

foreach ($usuarios as $usuario) {
    echo PHP_EOL . "Usuario: {$usuario}" . PHP_EOL;
    echo "────────────────────────────────────────" . PHP_EOL;
    echo "  " . $proxy->generarReporte($usuario) . PHP_EOL;
}

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Proxy (Estructural — GoF)    " . PHP_EOL;
echo "   ISO 27001: Control de acceso OK      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;