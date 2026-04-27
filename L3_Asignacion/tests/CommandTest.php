<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Command/command.php';

class CommandTest extends TestCase
{
    public function testEjecutarAgregaTexto(): void
    {
        // Arrange
        $doc      = new Documento();
        $historial = new HistorialComandos();

        // Act
        $historial->ejecutar(new ComandoEscribir($doc, "Hola"));

        // Assert
        $this->assertSame("Hola", $doc->getContenido());
    }

    public function testDeshacerEliminaUltimoTexto(): void
    {
        // Arrange
        $doc      = new Documento();
        $historial = new HistorialComandos();
        $historial->ejecutar(new ComandoEscribir($doc, "Hola "));
        $historial->ejecutar(new ComandoEscribir($doc, "Mundo"));

        // Act
        $historial->deshacer();

        // Assert
        $this->assertSame("Hola ", $doc->getContenido());
    }

    public function testMultiplesEjecuciones(): void
    {
        // Arrange
        $doc      = new Documento();
        $historial = new HistorialComandos();

        // Act
        $historial->ejecutar(new ComandoEscribir($doc, "A"));
        $historial->ejecutar(new ComandoEscribir($doc, "B"));
        $historial->ejecutar(new ComandoEscribir($doc, "C"));

        // Assert
        $this->assertSame("ABC", $doc->getContenido());
    }
}