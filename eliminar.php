<?php

$host = 'localhost';
$dbname = 'proyecto_final';
$username = 'root';
$password = '';

try {
  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
 
  if (isset($_GET['id'])) {
   
    $id = $_GET['id'];
    
    $sql = "DELETE FROM usuarios WHERE id = :id";
    
    $statement = $conexion->prepare($sql);
    
    $statement->execute(['id' => $id]);
    
    header('Location: index.php');
   
  $conexion->exec("SET @count = 0;");
  $conexion->exec("UPDATE usuarios SET id = (@count:=@count+1) ORDER BY id;");
  $conexion->exec("ALTER TABLE usuarios AUTO_INCREMENT = 1;");
  header('Location: index.php');
  exit;
  }
} catch (PDOException $error) {
  echo "Error al conectar a la base de datos " . $error->getMessage();
}
?>