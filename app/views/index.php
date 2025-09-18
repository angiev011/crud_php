<?php
require_once __DIR__ . "/../controllers/controllerClientes.php";

$controller = new ClienteController();
$clientes = $controller->index();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Clientes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h1 class="mb-4">Lista de Clientes</h1>
  <a href="create.php" class="btn btn-success mb-3">➕ Nuevo Cliente</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Correo</th>
        <th>Teléfono</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($clientes)): ?>
        <?php foreach($clientes as $c): ?>
          <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['nombre'] ?></td>
            <td><?= $c['correo'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td>
              <a href="../controllers/routerCliente.php?action=edit&id=<?= $c['id'] ?>" class="btn btn-warning btn-sm">✏ Editar</a>
              <a href="../controllers/routerCliente.php?action=delete&id=<?= $c['id'] ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('¿Seguro que deseas eliminar este cliente?');">🗑 Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="5" class="text-center">No hay clientes</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
