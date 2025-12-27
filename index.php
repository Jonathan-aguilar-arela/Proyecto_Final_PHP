<?php 

$host = 'localhost';
$dbname = 'proyecto_final';
$username='root';
$password = '';

try{

  $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

  if($_SERVER['REQUEST_METHOD'] === 'POST'){
    
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios VALUES(null, :nombre, :email)";
    $statement = $conexion->prepare($sql);
    

    $statement->execute(['nombre' => $nombre, 'email' => $email ]);
    
  }

  $statement = $conexion->query("SELECT * FROM usuarios");
  $usuarios = $statement->fetchAll();

} catch(PDOException $error){
  echo "Error al conectar a la base de datos " . $error->getMessage();
}

require "index.view.php";
?>