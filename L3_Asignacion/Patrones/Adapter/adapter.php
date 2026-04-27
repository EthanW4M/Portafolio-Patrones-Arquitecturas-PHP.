<?php

/**
 * PATRON ADAPTER (Estructural — GoF)
 * ─────────────────────────────────────────────────────────
 * Permite que interfaces incompatibles trabajen juntas,
 * actuando como un traductor entre dos clases.
 *
 * Caso de uso: Adaptador de pasarelas de pago.
 * ISO 27001: Integracion segura con servicios externos
 * sin exponer la implementacion interna.
 */

declare(strict_types=1);

// ── INTERFAZ ESPERADA POR EL CLIENTE ──────────────────

interface PasarelaPago
{
    public function pagar(float $monto): string;
}

// ── CLASE INCOMPATIBLE (Servicio externo legado) ───────

class PayPalLegacy
{
    public function enviarPago(float $cantidad, string $moneda): string
    {
        return "PayPal: Pago de {$cantidad} {$moneda} procesado.";
    }
}

// ── ADAPTER — Traduce la interfaz incompatible ─────────

class PayPalAdapter implements PasarelaPago
{
    private PayPalLegacy $paypal;

    public function __construct(PayPalLegacy $paypal)
    {
        $this->paypal = $paypal;
    }

    public function pagar(float $monto): string
    {
        return $this->paypal->enviarPago($monto, 'USD');
    }
}

// ── CLIENTE — Solo conoce PasarelaPago ────────────────

function procesarPago(PasarelaPago $pasarela, float $monto): void
{
    echo "  Resultado : " . $pasarela->pagar($monto) . PHP_EOL;
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON ADAPTER                       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$paypal  = new PayPalLegacy();
$adapter = new PayPalAdapter($paypal);

echo PHP_EOL . "Procesando pago via PayPal (adaptado):" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
procesarPago($adapter, 150.00);

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Adapter (Estructural — GoF)  " . PHP_EOL;
echo "   ISO 27001: Integracion segura OK     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;