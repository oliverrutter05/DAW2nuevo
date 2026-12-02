<?php

session_start();
$nombre = $_SESSION['nombre'] ?? 'Invitado';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2</title>
</head>
<body>
    
    <p>Perfil. Nombre: <?php echo htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8'); ?> </p>

</body>
</html>