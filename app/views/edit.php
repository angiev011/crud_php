
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Cliente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <h1>Editar Cliente</h1>
  <form method="POST" action="../controllers/routerCliente.php?action=update" class="mt-4">
    <input type="hidden" name="id" value="<?= $cliente['id'] ?>">

    <div class="mb-3">
      <label class="form-label">Nombre</label>
      <input type="text" name="nombre" class="form-control" value="<?= $cliente['nombre'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Correo</label>
      <input type="email" name="correo" class="form-control" value="<?= $cliente['correo'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Teléfono</label>
      <input type="text" name="telefono" class="form-control" value="<?= $cliente['telefono'] ?>">
    </div>
    <button type="submit" class="btn btn-primary">💾 Actualizar</button>
    <a href="index.php" class="btn btn-secondary">↩ Volver</a>
  </form>
</div>

</body>
</html>
