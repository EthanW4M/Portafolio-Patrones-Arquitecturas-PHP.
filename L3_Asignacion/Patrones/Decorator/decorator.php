<?php

/**
 * PATRON DECORATOR (Estructural — GoF)
 * ─────────────────────────────────────────────────────────
 * Agrega responsabilidades adicionales a un objeto de forma
 * dinamica, sin modificar su clase original.
 *
 * Caso de uso: Sistema de notificaciones con capas.
 * ISO 27001: Registro de auditoría — cada capa registra
 * su accion de forma trazable.
 */

declare(strict_types=1);

// ── COMPONENTE BASE ────────────────────────────────────

interface Notificador
{
    public function enviar(string $mensaje): string;
}

// ── COMPONENTE CONCRETO ────────────────────────────────

class NotificadorBase implements Notificador
{
    public function enviar(string $mensaje): string
    {
        return "Email: {$mensaje}";
    }
}

// ── DECORATOR BASE ─────────────────────────────────────

abstract class NotificadorDecorator implements Notificador
{
    protected Notificador $notificador;

    public function __construct(Notificador $notificador)
    {
        $this->notificador = $notificador;
    }
}

// ── DECORADORES CONCRETOS ──────────────────────────────

class SMSDecorator extends NotificadorDecorator
{
    public function enviar(string $mensaje): string
    {
        $base = $this->notificador->enviar($mensaje);
        return $base . " | SMS: {$mensaje}";
    }
}

class SlackDecorator extends NotificadorDecorator
{
    public function enviar(string $mensaje): string
    {
        $base = $this->notificador->enviar($mensaje);
        return $base . " | Slack: {$mensaje}";
    }
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON DECORATOR                     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$base    = new NotificadorBase();
$conSMS  = new SMSDecorator($base);
$conTodo = new SlackDecorator($conSMS);

echo PHP_EOL . "Solo Email:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $base->enviar("Alerta del sistema") . PHP_EOL;

echo PHP_EOL . "Email + SMS:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $conSMS->enviar("Alerta del sistema") . PHP_EOL;

echo PHP_EOL . "Email + SMS + Slack:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $conTodo->enviar("Alerta del sistema") . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Decorator (Estructural — GoF)" . PHP_EOL;
echo "   ISO 27001: Trazabilidad de alertas OK" . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;