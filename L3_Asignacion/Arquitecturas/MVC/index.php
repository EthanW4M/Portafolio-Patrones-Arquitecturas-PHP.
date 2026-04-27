<?php

/**
 * PUNTO DE ENTRADA — MVC
 * Responsabilidad: Iniciar el controlador y orquestar
 * las acciones. Simula una solicitud del cliente.
 */

declare(strict_types=1);

require_once __DIR__ . '/Controller/UserController.php';

$controller = new UserController();

$controller->mostrarTodos();
$controller->buscarUsuario(2);
$controller->cerrar();