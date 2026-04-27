<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../Patrones/ChainOfResponsibility/chain_of_responsibility.php';

class ChainOfResponsibilityTest extends TestCase
{
    private function buildChain(): ValidadorAutenticacion
    {
        $auth      = new ValidadorAutenticacion();
        $permisos  = new ValidadorPermisos();
        $rateLimit = new ValidadorRateLimit();
        $auth->setSiguiente($permisos)->setSiguiente($rateLimit);
        return $auth;
    }

    public function testAnonimoEsRechazado(): void
    {
        // Arrange
        $chain = $this->buildChain();

        // Act
        $resultado = $chain->validar("anonimo");

        // Assert
        $this->assertStringContainsString("RECHAZADO", $resultado);
    }

    public function testInvitadoEsRechazadoPorPermisos(): void
    {
        // Arrange
        $chain = $this->buildChain();

        // Act
        $resultado = $chain->validar("invitado");

        // Assert
        $this->assertStringContainsString("RECHAZADO", $resultado);
    }

    public function testAdminEsAprobado(): void
    {
        // Arrange
        $chain = $this->buildChain();

        // Act
        $resultado = $chain->validar("admin");

        // Assert
        $this->assertStringContainsString("OK", $resultado);
    }
}