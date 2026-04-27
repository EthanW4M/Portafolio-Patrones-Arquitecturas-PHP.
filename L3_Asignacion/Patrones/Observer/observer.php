<?php

/**
 * PATRON OBSERVER (Comportamiento — GoF)
 * ─────────────────────────────────────────────────────────
 * Define una dependencia uno-a-muchos entre objetos, de modo
 * que cuando uno cambia de estado, todos sus dependientes
 * son notificados automaticamente.
 *
 * Caso de uso: Sistema de alertas de seguridad.
 * ISO 27001: Notificacion de incidentes — multiples
 * receptores son alertados ante un evento de seguridad.
 */

declare(strict_types=1);

// ── INTERFACES ─────────────────────────────────────────

interface Observador
{
    public function actualizar(string $evento): void;
}

interface Sujeto
{
    public function suscribir(Observador $observador): void;
    public function desuscribir(Observador $observador): void;
    public function notificar(string $evento): void;
}

// ── SUJETO CONCRETO ────────────────────────────────────

class SistemaSeguridad implements Sujeto
{
    /** @var Observador[] */
    private array $observadores = [];

    public function suscribir(Observador $observador): void
    {
        $this->observadores[] = $observador;
    }

    public function desuscribir(Observador $observador): void
    {
        $this->observadores = array_filter(
            $this->observadores,
            fn(Observador $o) => $o !== $observador
        );
    }

    public function notificar(string $evento): void
    {
        foreach ($this->observadores as $observador) {
            $observador->actualizar($evento);
        }
    }

    public function detectarIntento(string $evento): void
    {
        echo "  [Sistema] Evento detectado: {$evento}" . PHP_EOL;
        $this->notificar($evento);
    }
}

// ── OBSERVADORES CONCRETOS ─────────────────────────────

class LogAuditoria implements Observador
{
    public function actualizar(string $evento): void
    {
        echo "  [Log]   Registrando en auditoria: {$evento}" . PHP_EOL;
    }
}

class AlertaEmail implements Observador
{
    public function actualizar(string $evento): void
    {
        echo "  [Email] Enviando alerta por email: {$evento}" . PHP_EOL;
    }
}

class AlertaSMS implements Observador
{
    public function actualizar(string $evento): void
    {
        echo "  [SMS]   Enviando alerta por SMS: {$evento}" . PHP_EOL;
    }
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON OBSERVER                      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$sistema = new SistemaSeguridad();

$log   = new LogAuditoria();
$email = new AlertaEmail();
$sms   = new AlertaSMS();

$sistema->suscribir($log);
$sistema->suscribir($email);
$sistema->suscribir($sms);

echo PHP_EOL . "Intento de acceso no autorizado:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$sistema->detectarIntento("Acceso no autorizado — IP: 192.168.1.99");

$sistema->desuscribir($sms);

echo PHP_EOL . "Fallo de autenticacion (sin SMS):" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$sistema->detectarIntento("Fallo de autenticacion — Usuario: root");

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Observer (Comportamiento)    " . PHP_EOL;
echo "   ISO 27001: Notificacion incidentes OK" . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;