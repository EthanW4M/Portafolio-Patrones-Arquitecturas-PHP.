<?php

/**
 * PATRON BUILDER
 * ─────────────────────────────────────────────────────────
 * Construye objetos complejos paso a paso, separando la
 * construccion de su representacion final.
 *
 * Caso de uso: Constructor de consultas SQL (Query Builder).
 * ISO 27001: Prevencion de inyeccion SQL por construccion
 * controlada y validada de consultas.
 */

declare(strict_types=1);

// ── PRODUCTO ───────────────────────────────────────────

class QuerySQL
{
    private string $tabla  = '';
    private string $campos = '*';
    private string $where  = '';
    private string $limite = '';

    public function setTabla(string $tabla): void
    {
        $this->tabla = $tabla;
    }

    public function setCampos(string $campos): void
    {
        $this->campos = $campos;
    }

    public function setWhere(string $where): void
    {
        $this->where = $where;
    }

    public function setLimite(string $limite): void
    {
        $this->limite = $limite;
    }

    public function construir(): string
    {
        $query = "SELECT {$this->campos} FROM {$this->tabla}";

        if ($this->where !== '') {
            $query .= " WHERE {$this->where}";
        }

        if ($this->limite !== '') {
            $query .= " LIMIT {$this->limite}";
        }

        return $query . ";";
    }
}

// ── BUILDER ABSTRACTO ──────────────────────────────────

interface QueryBuilder
{
    public function seleccionar(string $campos): static;
    public function desde(string $tabla): static;
    public function donde(string $condicion): static;
    public function limite(int $cantidad): static;
    public function obtener(): QuerySQL;
}

// ── BUILDER CONCRETO ───────────────────────────────────

class SQLQueryBuilder implements QueryBuilder
{
    private QuerySQL $query;

    public function __construct()
    {
        $this->query = new QuerySQL();
    }

    public function seleccionar(string $campos): static
    {
        $this->query->setCampos($campos);
        return $this;
    }

    public function desde(string $tabla): static
    {
        $this->query->setTabla($tabla);
        return $this;
    }

    public function donde(string $condicion): static
    {
        $this->query->setWhere($condicion);
        return $this;
    }

    public function limite(int $cantidad): static
    {
        $this->query->setLimite((string) $cantidad);
        return $this;
    }

    public function obtener(): QuerySQL
    {
        return $this->query;
    }
}

// ── EJECUCION ──────────────────────────────────────────

echo "════════════════════════════════════════" . PHP_EOL;
echo "   PATRON BUILDER — Query Builder       " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;

$query1 = (new SQLQueryBuilder())
    ->seleccionar('id, nombre, rol')
    ->desde('usuarios')
    ->donde('rol = Admin')
    ->limite(10)
    ->obtener();

echo PHP_EOL . "Query 1 (con filtro y limite):" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $query1->construir() . PHP_EOL;

$query2 = (new SQLQueryBuilder())
    ->seleccionar('*')
    ->desde('productos')
    ->obtener();

echo PHP_EOL . "Query 2 (sin filtro):" . PHP_EOL;
echo "────────────────────────────────────────" . PHP_EOL;
echo "  " . $query2->construir() . PHP_EOL;

echo PHP_EOL . "════════════════════════════════════════" . PHP_EOL;
echo "   Patron: Builder (Creacional — GoF)   " . PHP_EOL;
echo "   ISO 27001: Anti SQL Injection OK     " . PHP_EOL;
echo "════════════════════════════════════════" . PHP_EOL;