<?php 

$host = 'localhost';
$dbname = 'proyecto_final';
$username = 'root';
$password = '';

try {

  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "SELECT * FROM usuarios WHERE id = :id";
    $statement = $conexion->prepare($sql);
    $statement->execute(['id' => $id]);

    $usuarioEditar = $statement->fetch();

    if (!$usuarioEditar) {
      echo "Usuario no encontrado";
      exit;
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      $nombre = $_POST['nombre'];
      $email  = $_POST['email'];

      $sql = "UPDATE usuarios SET nombre = :nombre, email = :email WHERE id = :id";
      $statement = $conexion->prepare($sql);

      $statement->execute([
        'id' => $id,
        'nombre' => $nombre,
        'email' => $email
      ]);

      header('Location: index.php');
      exit;
    }

  } else {
    echo "ID no encontrado";
    exit;
  }

  $statement = $conexion->query("SELECT * FROM usuarios ORDER BY id ASC");
  $usuarios = $statement->fetchAll();

  $editando = true;

} catch(PDOException $error) {
  echo "Error al conectar a la base de datos " . $error->getMessage();
  exit;
}

require "index.view.php";
?>