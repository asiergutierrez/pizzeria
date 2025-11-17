<?php
require_once("./bbdd.php");
$message = "";
if(isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    header('Location: ./index.php');
}
try {
    $conecta = new PDO($cadena_conexion, $usuario, $clave);
    $query = "SELECT id, nombre, descripcion, precio, imagen FROM pizzas where id = :id";
    $consulta = $conecta->prepare($query);
    $consulta->bindparam(":id", $id);
    $consulta->execute();
    foreach ($consulta as $pizza) {
        $nombre = $pizza['nombre'];
        $imagen = $pizza['imagen'];
        $descripcion = $pizza['descripcion'];
        $precio = $pizza['precio'];
    }
} catch (PDOException $e) {
    $message = 'Error conectando a la base de datos: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizzería la mia masa! - Pizza <?= $nombre; ?></title>
    <style>
        img {
            width: 150px;
        }
    </style>
</head>
<body>
    <?php require_once("./menu.php"); 
    ?>
    <img src="./assets/images/pizza/<?php htmlspecialchars($imagen); ?>" alt="Imagen de pizza <?= $nombre; ?>">
    <h1><?= $nombre ?></h1>
    <p><?= nl2br($descripcion) ?></p>
    <p><?= $precio . '€'; ?></p>
</body>
</html>