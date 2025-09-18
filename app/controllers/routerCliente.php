<?php
require_once __DIR__ . "/../models/clientes.php";
require_once __DIR__ . "/controllerClientes.php";

$controller = new ClienteController();

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'store':
       if ($controller->store($_POST)) {
        // ✅ Redirigir al index si se crea bien
        header("Location: ../views/index.php");
        exit;
       } else {
        echo "Error al crear el cliente";
       }
      break;


    case 'update':
       if ($controller->update($_POST)) {
        header("Location: ../views/index.php"); 
        exit;
       } else {
        echo "Error al actualizar cliente";
    }
        break;

    case 'delete':
        if ($controller->delete($_GET['id'])) {
        header("Location: ../views/index.php"); 
        exit;
        } else {
        echo "Error al eliminar cliente";
        }
        break;

    case 'edit':
        $id = $_GET['id'] ?? null;
        if ($id) {
        $cliente = $controller->getById($id); // Necesitas este método en ClienteController
        include __DIR__ . "/../views/edit.php";
        }
        break;

    default:
        // Mostrar lista por defecto
        $clientes = $controller->index();
        require "../views/index.php";
        break;
}
