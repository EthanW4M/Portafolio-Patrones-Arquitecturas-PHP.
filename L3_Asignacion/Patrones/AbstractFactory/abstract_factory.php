<?php

/**
 * PATRON ABSTRACT FACTORY
 * ─────────────────────────────────────────────────────────
 * Proporciona una interfaz para crear familias de objetos
 * relacionados sin especificar sus clases concretas.
 *
 * Caso de uso: UI multiplataforma (Windows vs Linux).
 * ISO 27001: Consistencia de componentes por entorno,
 * evitando incompatibilidades entre sistemas.
 */

declare(strict_types=1);

// ── PRODUCTOS ABSTRACTOS ───────────────────────────────

interface Boton
{
    public function render(): string;
}

interface Checkbox
{
    public function render(): string;
}

// ── FAMILIA WINDOWS ────────────────────────────────────

class BotonWindows implements Boton
{
    public function render(): string
    {
        return "[ Boton Windows ]";
    }
}

class CheckboxWindows implements Checkbox
{
    public function render(): string
    {
        return "[x] Checkbox Windows";
    }
}

// ── FAMILIA LINUX ──────────────────────────────────────

class BotonLinux implements Boton
{
    public function render(): string
    {
        return "( Boton Linux )";
    }
}

class CheckboxLinux implements Checkbox
{
    public function render(): string
    {
        return "(x) Checkbox Linux";
    }
}

// ── FABRICA ABSTRACTA ──────────────────────────────────

interface UIFactory
{
    public function crearBoton(): Boton;
    public function crearCheckbox(): Checkbox;
}

// ── FABRICAS CONCRETAS ─────────────────────────────────

class WindowsFactory implements UIFactory
{
    public function crearBoton(): Boton
    {
        return new BotonWindows();
    }

    public function crearCheckbox(): Checkbox
    {
        return new CheckboxWindows();
    }
}

class LinuxFactory implements UIFactory
{
    public function crearBoton(): Boton
    {
        return new BotonLinux();
    }

    public function crearCheckbox(): Checkbox
    {
        return new CheckboxLinux();
    }
}

// ── CLIENTE ────────────────────────────────────────────

function renderizarUI(UIFactory $factory): void
{
    $boton    = $factory->crearBoton();
    $checkbox = $factory->crearCheckbox();
    echo "  Boton   : " . $boton->render()    . PHP_EOL;
    echo "  Checkbox: " . $checkbox->render() . PHP_EOL;
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON ABSTRACT FACTORY              " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

echo PHP_EOL . "Familia Windows:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
renderizarUI(new WindowsFactory());

echo PHP_EOL . "Familia Linux:" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
renderizarUI(new LinuxFactory());

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Abstract Factory (Creacional)" . PHP_EOL;
echo "   ISO 27001: Consistencia de entorno OK" . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;