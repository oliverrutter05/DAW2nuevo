<?php

session_start();

$_SESSION['nombre'] = 'Lucía';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
<body>

    <p>Nombre de sesión: <?php echo htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, "UTF-8"); ?> </p>
    
</body>
</html>