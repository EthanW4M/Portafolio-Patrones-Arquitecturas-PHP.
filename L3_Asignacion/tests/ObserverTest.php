<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/Observer/observer.php';

class ObserverTest extends TestCase
{
    public function testSistemaEsInstanciadoCorrectamente(): void
    {
        // Arrange & Act
        $sistema = new SistemaSeguridad();

        // Assert
        $this->assertInstanceOf(Sujeto::class, $sistema);
    }

    public function testObservadorImplementaInterfaz(): void
    {
        // Arrange & Act
        $log = new LogAuditoria();

        // Assert
        $this->assertInstanceOf(Observador::class, $log);
    }

    public function testMultiplesObservadoresImplementanInterfaz(): void
    {
        // Arrange & Act
        $email = new AlertaEmail();
        $sms   = new AlertaSMS();

        // Assert
        $this->assertInstanceOf(Observador::class, $email);
        $this->assertInstanceOf(Observador::class, $sms);
    }
}