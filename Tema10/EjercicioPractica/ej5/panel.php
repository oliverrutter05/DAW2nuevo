<?php

session_start();

$nombre = $_SESSION['nombre'] ?? 'Desconocido';
$rol = $_SESSION['rol'] ?? 'Sin rol';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
</head>
<body>

    <p>Nombre: <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?> </p>
    <p>Rol: <?php echo htmlspecialchars($rol, ENT_QUOTES, 'UTF-8'); ?> </P>
    
</body>
</html>