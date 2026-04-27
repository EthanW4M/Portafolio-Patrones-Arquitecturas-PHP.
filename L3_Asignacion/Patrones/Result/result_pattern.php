<?php

/**
 * PATRON RESULT (Moderno — Manejo seguro de errores)
 * ─────────────────────────────────────────────────────────
 * Reemplaza el uso de excepciones para errores esperados.
 * Toda operacion retorna un objeto Result que obliga al
 * cliente a manejar explicitamente exito y fracaso.
 *
 * Caso de uso: Validacion y registro de usuarios.
 * ISO 27001: Ningún fallo pasa desapercibido — el resultado
 * siempre debe inspeccionarse antes de continuar.
 */

declare(strict_types=1);

// ── CLASE RESULT ───────────────────────────────────────

class Result
{
    private bool   $exitoso;
    private string $valor;
    private string $error;

    private function __construct(bool $exitoso, string $valor, string $error)
    {
        $this->exitoso = $exitoso;
        $this->valor   = $valor;
        $this->error   = $error;
    }

    public static function success(string $valor): self
    {
        return new self(true, $valor, '');
    }

    public static function failure(string $error): self
    {
        return new self(false, '', $error);
    }

    public function esExitoso(): bool
    {
        return $this->exitoso;
    }

    public function getValor(): string
    {
        return $this->valor;
    }

    public function getError(): string
    {
        return $this->error;
    }
}

// ── SERVICIO DE USUARIOS ───────────────────────────────

class UserService
{
    public function registrar(string $email, string $password): Result
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return Result::failure("Email invalido: {$email}");
        }

        if (strlen($password) < 8) {
            return Result::failure("Password muy corto. Minimo 8 caracteres.");
        }

        return Result::success("Usuario registrado exitosamente: {$email}");
    }
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON RESULT                        " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$service = new UserService();

$casos = [
    ['email' => 'kelvin@unefa.edu.ve', 'pass' => 'segura123'],
    ['email' => 'email-invalido',      'pass' => 'segura123'],
    ['email' => 'otro@correo.com',     'pass' => '123'],
];

foreach ($casos as $caso) {
    echo PHP_EOL . "Intentando registrar: {$caso['email']}" . PHP_EOL;
    echo "────────────────────────────────────────" . PHP_EOL;

    $resultado = $service->registrar($caso['email'], $caso['pass']);

    if ($resultado->esExitoso()) {
        echo "  OK  : " . $resultado->getValor() . PHP_EOL;
    } else {
        echo "  ERR : " . $resultado->getError() . PHP_EOL;
    }
}

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Result (Moderno)             " . PHP_EOL;
echo "   ISO 27001: Control de fallos OK      " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;