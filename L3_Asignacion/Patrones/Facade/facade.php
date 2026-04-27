<?php

/**
 * PATRON FACADE (Estructural — GoF)
 * ─────────────────────────────────────────────────────────
 * Proporciona una interfaz simplificada a un subsistema
 * complejo, ocultando su complejidad interna.
 *
 * Caso de uso: Sistema de procesamiento de pedidos.
 * ISO 27001: Superficie de ataque reducida — el cliente
 * solo interactua con un punto de entrada controlado.
 */

declare(strict_types=1);

// ── SUBSISTEMAS COMPLEJOS ──────────────────────────────

class Inventario
{
    public function verificarStock(string $producto): bool
    {
        echo "  [Inventario] Verificando stock de: {$producto}" . PHP_EOL;
        return true;
    }
}

class Pago
{
    public function procesarPago(float $monto): bool
    {
        echo "  [Pago] Procesando pago de: {$monto} USD" . PHP_EOL;
        return true;
    }
}

class Envio
{
    public function programarEnvio(string $producto): string
    {
        echo "  [Envio] Programando envio de: {$producto}" . PHP_EOL;
        return "ENV-" . strtoupper($producto) . "-001";
    }
}

class Facturacion
{
    public function emitirFactura(string $codigo): void
    {
        echo "  [Facturacion] Factura emitida. Codigo: {$codigo}" . PHP_EOL;
    }
}

// ── FACADE — Punto de entrada unico ───────────────────

class PedidoFacade
{
    private Inventario   $inventario;
    private Pago         $pago;
    private Envio        $envio;
    private Facturacion  $facturacion;

    public function __construct()
    {
        $this->inventario  = new Inventario();
        $this->pago        = new Pago();
        $this->envio       = new Envio();
        $this->facturacion = new Facturacion();
    }

    public function realizarPedido(string $producto, float $monto): void
    {
        echo "  Iniciando pedido de: {$producto}" . PHP_EOL;
        echo "────────────────────────────────────────" . PHP_EOL;

        $hayStock = $this->inventario->verificarStock($producto);

        if (!$hayStock) {
            echo "  Sin stock disponible." . PHP_EOL;
            return;
        }

        $pagado = $this->pago->procesarPago($monto);

        if (!$pagado) {
            echo "  Pago rechazado." . PHP_EOL;
            return;
        }

        $codigo = $this->envio->programarEnvio($producto);
        $this->facturacion->emitirFactura($codigo);

        echo "────────────────────────────────────────" . PHP_EOL;
        echo "  Pedido completado exitosamente." . PHP_EOL;
    }
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON FACADE                        " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;
echo PHP_EOL;

$pedido = new PedidoFacade();
$pedido->realizarPedido("Laptop", 850.00);

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Facade (Estructural — GoF)   " . PHP_EOL;
echo "   ISO 27001: Superficie de ataque OK   " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;