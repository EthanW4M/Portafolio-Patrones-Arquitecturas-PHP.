<?php

/**
 * PATRON FLYWEIGHT (Estructural — GoF)
 * Caso de uso: Renderizado de caracteres en un editor de texto.
 * ISO 27001: Optimizacion de memoria evita condiciones de
 * denegacion de servicio por consumo excesivo de recursos.
 */

declare(strict_types=1);

class CaracterFlyweight
{
    private string $simbolo;
    private string $fuente;

    public function __construct(string $simbolo, string $fuente)
    {
        $this->simbolo = $simbolo;
        $this->fuente  = $fuente;
    }

    public function renderizar(int $posicion): void
    {
        echo "  [{$this->simbolo}] Fuente: {$this->fuente} | Pos: {$posicion}" . PHP_EOL;
    }
}

class FlyweightFactory
{
    /** @var array<string, CaracterFlyweight> */
    private array $cache = [];

    public function obtener(string $simbolo, string $fuente): CaracterFlyweight
    {
        $clave = "{$simbolo}_{$fuente}";

        if (!isset($this->cache[$clave])) {
            $this->cache[$clave] = new CaracterFlyweight($simbolo, $fuente);
            echo "  [Factory] Creando nuevo flyweight: {$clave}" . PHP_EOL;
        }

        return $this->cache[$clave];
    }

    public function totalCacheados(): int
    {
        return count($this->cache);
    }
}

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON FLYWEIGHT                     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$factory = new FlyweightFactory();

$texto = ['H', 'o', 'l', 'a', 'H', 'o'];

echo PHP_EOL . "Renderizando texto: 'HolaHo'" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;

foreach ($texto as $pos => $char) {
    $fw = $factory->obtener($char, "Arial");
    $fw->renderizar($pos);
}

echo PHP_EOL . "  Objetos unicos en cache: " . $factory->totalCacheados() . PHP_EOL;
echo "  Caracteres renderizados : " . count($texto) . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Flyweight (Estructural — GoF)" . PHP_EOL;
echo "   ISO 27001: Optimizacion recursos OK  " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;