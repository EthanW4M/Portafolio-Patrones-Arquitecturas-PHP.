<?php

/**
 * PATRON CHAIN OF RESPONSIBILITY (Comportamiento — GoF)
 * Caso de uso: Pipeline de validacion de solicitudes HTTP.
 * ISO 27001: Cada nivel de validacion actua como control
 * de seguridad independiente y auditable.
 */

declare(strict_types=1);

abstract class Validador
{
    private ?Validador $siguiente = null;

    public function setSiguiente(Validador $validador): Validador
    {
        $this->siguiente = $validador;
        return $validador;
    }

    protected function pasarSiguiente(string $solicitud): string
    {
        if ($this->siguiente !== null) {
            return $this->siguiente->validar($solicitud);
        }
        return "OK: Solicitud aprobada — {$solicitud}";
    }

    abstract public function validar(string $solicitud): string;
}

class ValidadorAutenticacion extends Validador
{
    public function validar(string $solicitud): string
    {
        if ($solicitud === "anonimo") {
            return "RECHAZADO: Usuario no autenticado.";
        }
        echo "  [Auth] Autenticacion OK." . PHP_EOL;
        return $this->pasarSiguiente($solicitud);
    }
}

class ValidadorPermisos extends Validador
{
    public function validar(string $solicitud): string
    {
        if ($solicitud === "invitado") {
            return "RECHAZADO: Sin permisos suficientes.";
        }
        echo "  [Permisos] Permisos OK." . PHP_EOL;
        return $this->pasarSiguiente($solicitud);
    }
}

class ValidadorRateLimit extends Validador
{
    public function validar(string $solicitud): string
    {
        echo "  [RateLimit] Limite de solicitudes OK." . PHP_EOL;
        return $this->pasarSiguiente($solicitud);
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON CHAIN OF RESPONSIBILITY       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$auth      = new ValidadorAutenticacion();
$permisos  = new ValidadorPermisos();
$rateLimit = new ValidadorRateLimit();

$auth->setSiguiente($permisos)->setSiguiente($rateLimit);

$solicitudes = ['anonimo', 'invitado', 'admin'];

foreach ($solicitudes as $solicitud) {
    echo PHP_EOL . "Solicitud: {$solicitud}" . PHP_EOL;
    echo "────────────────────────────────────────" . PHP_EOL;
    echo "  " . $auth->validar($solicitud) . PHP_EOL;
}

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Chain of Responsibility      " . PHP_EOL;
echo "   ISO 27001: Pipeline de seguridad OK  " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;