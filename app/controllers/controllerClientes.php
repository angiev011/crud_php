<?php
require_once __DIR__ . "/../models/clientes.php";

class ClienteController {

    // Listar todos los clientes
    public function index() {
        $cliente = new Cliente();
        $stmt = $cliente->listar();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Crear cliente
    public function store($data) {
        $cliente = new Cliente();
        $cliente->nombre = $data['nombre'];
        $cliente->correo = $data['correo'];
        $cliente->telefono = $data['telefono'];

        return $cliente->crear();
    }

    // Actualizar cliente
    public function update($data) {
        $cliente = new Cliente();
        $cliente->id = $data['id'];
        $cliente->nombre = $data['nombre'];
        $cliente->correo = $data['correo'];
        $cliente->telefono = $data['telefono'];

        return $cliente->actualizar();
    }

    // Eliminar cliente
    public function delete($id) {
        $cliente = new Cliente();
        $cliente->id = $id;

        return $cliente->eliminar();
    }

    public function getById($id) {
    $cliente = new Cliente();
    $stmt = $cliente->listarPorId($id); // Método que debes crear en tu modelo
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

}
?>
