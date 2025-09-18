<?php
require_once __DIR__ . "/../config/database.php";

class Cliente {

    private $conexion;
    private $table = "clientes";

    public $id;
    public $nombre;
    public $correo;
    public $telefono;
    public $fecha_registro;

    public function __construct() {
        $database = new Database();
        $this->conexion = $database->getConnection();
    }

    // Listar todos los clientes
    public function listar() {
        $query = "SELECT id, nombre, correo, telefono, fecha_registro 
                  FROM " . $this->table . " 
                  ORDER BY id DESC";
        $stmt = $this->conexion->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Crear un nuevo cliente
    public function crear() {
        $query = "INSERT INTO " . $this->table . " (nombre, correo, telefono) 
                  VALUES (:nombre, :correo, :telefono)";
        $stmt = $this->conexion->prepare($query);

        // 🔹 Aquí corregí: antes usabas `$stmt = bindParam` (mal escrito), debe ser `$stmt->bindParam`
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":telefono", $this->telefono);

        return $stmt->execute();
    }

    // Actualizar cliente
    public function actualizar() {
        $query = "UPDATE " . $this->table . " 
                  SET nombre = :nombre, correo = :correo, telefono = :telefono 
                  WHERE id = :id";
        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":id", $this->id);
        $stmt->bindParam(":nombre", $this->nombre);
        $stmt->bindParam(":correo", $this->correo);
        $stmt->bindParam(":telefono", $this->telefono);

        return $stmt->execute();
    }

    // Eliminar cliente
    public function eliminar() {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conexion->prepare($query);

        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    //Listar cliente por ID
    public function listarPorId($id) {
    $query = "SELECT id, nombre, correo, telefono FROM " . $this->table . " WHERE id = :id";
    $stmt = $this->conexion->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    return $stmt;
}

}
?>
