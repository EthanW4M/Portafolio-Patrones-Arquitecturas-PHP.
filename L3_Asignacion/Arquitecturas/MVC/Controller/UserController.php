<?php

/**
 * CONTROLADOR — Capa de Coordinación
 * Responsabilidad: Recibir la solicitud, consultar el Modelo
 * y delegar la presentación a la Vista.
 * No contiene datos ni lógica de presentación directa.
 */

declare(strict_types=1);

require_once __DIR__ . '/../Model/UserModel.php';
require_once __DIR__ . '/../View/UserView.php';

class UserController
{
    private UserModel $model;
    private UserView $view;

    public function __construct()
    {
        $this->model = new UserModel();
        $this->view  = new UserView();
    }

    public function mostrarTodos(): void
    {
        $usuarios = $this->model->obtenerTodos();
        $this->view->mostrarLista($usuarios);
    }

    public function buscarUsuario(int $id): void
    {
        $usuarios  = $this->model->obtenerTodos();
        $resultado = $this->model->buscarPorId($usuarios, $id);
        $this->view->mostrarBusqueda($resultado, $id);
    }

    public function cerrar(): void
    {
        $this->view->mostrarPie();
    }
}