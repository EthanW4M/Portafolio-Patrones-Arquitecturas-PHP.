<?php

/**
 * PATRON MEDIATOR (Comportamiento — GoF)
 * Caso de uso: Sistema de chat entre componentes.
 * ISO 27001: Comunicacion centralizada evita dependencias
 * directas y facilita la auditoria de mensajes.
 */

declare(strict_types=1);

interface Mediador
{
    public function enviarMensaje(string $mensaje, Componente $remitente): void;
}

abstract class Componente
{
    protected Mediador $mediador;
    public string $nombre;

    public function __construct(Mediador $mediador, string $nombre)
    {
        $this->mediador = $mediador;
        $this->nombre   = $nombre;
    }

    abstract public function enviar(string $mensaje): void;
    abstract public function recibir(string $mensaje): void;
}

class Usuario extends Componente
{
    public function enviar(string $mensaje): void
    {
        echo "  [{$this->nombre}] Enviando: {$mensaje}" . PHP_EOL;
        $this->mediador->enviarMensaje($mensaje, $this);
    }

    public function recibir(string $mensaje): void
    {
        echo "  [{$this->nombre}] Recibido: {$mensaje}" . PHP_EOL;
    }
}

class SalaChat implements Mediador
{
    /** @var Componente[] */
    private array $participantes = [];

    public function registrar(Componente $componente): void
    {
        $this->participantes[] = $componente;
    }

    public function enviarMensaje(string $mensaje, Componente $remitente): void
    {
        foreach ($this->participantes as $participante) {
            if ($participante !== $remitente) {
                $participante->recibir($mensaje);
            }
        }
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON MEDIATOR                      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$sala = new SalaChat();

$u1 = new Usuario($sala, "Kelvin");
$u2 = new Usuario($sala, "Ana");
$u3 = new Usuario($sala, "Luis");

$sala->registrar($u1);
$sala->registrar($u2);
$sala->registrar($u3);

echo PHP_EOL . "Conversacion en sala:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
$u1->enviar("Hola a todos!");
echo PHP_EOL;
$u2->enviar("Bienvenidos al chat.");

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Mediator (Comportamiento)    " . PHP_EOL;
echo "   ISO 27001: Comunicacion auditada OK  " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;