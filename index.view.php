<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Gestion de Usuarios</title>
</head>
<body>
  <h1>Gestion de Usuarios</h1>
  <form action="<?php echo (isset($editando) && $editando) ? 'editar.php?id=' . $usuarioEditar['id'] : 'index.php'; ?>" method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required   value="<?php echo (isset($editando) && $editando) ? $usuarioEditar['nombre'] : ''; ?>">
    <input type="email" name="email" placeholder="Correo Electronico" required value="<?php echo (isset($editando) && $editando) ? $usuarioEditar['email'] : ''; ?>" >
    <button type="submit"><?php echo (isset($editando) && $editando) ? 'Actualizar' : 'Agregar Usuario'; ?></button>

  <?php if (isset($editando) && $editando): ?>
  <a href="index.php" style="margin-left:10px;">Cancelar</a>
  <?php endif; ?>

  </form>

  <h2>Lista de Usuarios</h2>
  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Acciones</th>
    </tr>

    <?php foreach($usuarios as $usuario){ ?>
    <tr>
      <td> <?php echo $usuario['id'] ?> </td>
      <td> <?php echo $usuario['nombre'] ?> </td>
      <td> <?php echo $usuario['email'] ?> </td>
      <td>
        <a href="editar.php?id=<?php echo $usuario['id'] ?>">Editar</a>
        <a href="eliminar.php?id=<?php echo $usuario['id'] ?>">Eliminar</a>
      </td>
    </tr>
    <?php } ?>

  </table>
</body>
</html>