<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Iterator/iterator.php';

class IteratorTest extends TestCase
{
    public function testIteradorRecorreTodosLosLogs(): void
    {
        // Arrange
        $coleccion = new ColeccionLogs();
        $coleccion->agregar(new LogEntry("Inicio", "INFO"));
        $coleccion->agregar(new LogEntry("Error", "ERROR"));

        // Act
        $iterador = $coleccion->getIterador();
        $contador = 0;
        while ($iterador->tieneSiguiente()) {
            $iterador->siguiente();
            $contador++;
        }

        // Assert
        $this->assertSame(2, $contador);
    }

    public function testColeccionCuentaCorrectamente(): void
    {
        // Arrange
        $coleccion = new ColeccionLogs();

        // Act
        $coleccion->agregar(new LogEntry("A", "INFO"));
        $coleccion->agregar(new LogEntry("B", "INFO"));
        $coleccion->agregar(new LogEntry("C", "INFO"));

        // Assert
        $this->assertSame(3, $coleccion->count());
    }

    public function testPrimerLogEsCorrecto(): void
    {
        // Arrange
        $coleccion = new ColeccionLogs();
        $coleccion->agregar(new LogEntry("Primer log", "INFO"));

        // Act
        $iterador = $coleccion->getIterador();
        $log      = $iterador->siguiente();

        // Assert
        $this->assertSame("Primer log", $log->mensaje);
    }
}