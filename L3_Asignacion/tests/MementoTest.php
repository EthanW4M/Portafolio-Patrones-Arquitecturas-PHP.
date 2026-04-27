<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Memento/memento.php';

class MementoTest extends TestCase
{
    public function testGuardarYRestaurarEstado(): void
    {
        // Arrange
        $editor    = new Editor();
        $historial = new Historial();
        $editor->escribir("Hola");
        $historial->guardar($editor->guardar());

        // Act
        $editor->escribir(" Mundo");
        $memento = $historial->deshacer();
        if ($memento !== null) {
            $editor->restaurar($memento);
        }

        // Assert
        $this->assertSame("Hola", $editor->getContenido());
    }

    public function testEditorAcumulaTexto(): void
    {
        // Arrange
        $editor = new Editor();

        // Act
        $editor->escribir("Hola ");
        $editor->escribir("Mundo");

        // Assert
        $this->assertSame("Hola Mundo", $editor->getContenido());
    }

    public function testMementoGuardaEstadoCorrecto(): void
    {
        // Arrange
        $editor = new Editor();
        $editor->escribir("Estado inicial");

        // Act
        $memento = $editor->guardar();

        // Assert
        $this->assertSame("Estado inicial", $memento->getEstado());
    }
}