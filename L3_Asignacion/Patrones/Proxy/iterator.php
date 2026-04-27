<?php

/**
 * PATRON ITERATOR (Comportamiento — GoF)
 * Caso de uso: Recorrido de una coleccion de logs.
 * ISO 27001: Acceso secuencial y controlado a registros
 * de auditoria sin exponer la estructura interna.
 */

declare(strict_types=1);

class LogEntry
{
    public string $mensaje;
    public string $nivel;

    public function __construct(string $mensaje, string $nivel)
    {
        $this->mensaje = $mensaje;
        $this->nivel   = $nivel;
    }
}

class ColeccionLogs implements \Countable
{
    /** @var LogEntry[] */
    private array $logs = [];

    public function agregar(LogEntry $log): void
    {
        $this->logs[] = $log;
    }

    public function count(): int
    {
        return count($this->logs);
    }

    public function getIterador(): IteradorLogs
    {
        return new IteradorLogs($this->logs);
    }
}

class IteradorLogs
{
    /** @var LogEntry[] */
    private array $logs;
    private int   $posicion = 0;

    /**
     * @param LogEntry[] $logs
     */
    public function __construct(array $logs)
    {
        $this->logs = $logs;
    }

    public function tieneSiguiente(): bool
    {
        return $this->posicion < count($this->logs);
    }

    public function siguiente(): LogEntry
    {
        return $this->logs[$this->posicion++];
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON ITERATOR                      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$coleccion = new ColeccionLogs();
$coleccion->agregar(new LogEntry("Sistema iniciado", "INFO"));
$coleccion->agregar(new LogEntry("Intento de acceso fallido", "WARNING"));
$coleccion->agregar(new LogEntry("Conexion rechazada", "ERROR"));
$coleccion->agregar(new LogEntry("Reporte generado", "INFO"));

echo PHP_EOL . "Recorriendo logs del sistema:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;

$iterador = $coleccion->getIterador();

while ($iterador->tieneSiguiente()) {
    $log = $iterador->siguiente();
    echo "  [{$log->nivel}] {$log->mensaje}" . PHP_EOL;
}

echo PHP_EOL . "  Total de logs: " . $coleccion->count() . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Iterator (Comportamiento)    " . PHP_EOL;
echo "   ISO 27001: Acceso controlado OK      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;