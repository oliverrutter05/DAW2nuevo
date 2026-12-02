<?php
session_start();

$decoracion = $_GET['decoracion'] ?? '';
$decNavidad = ['árbol', 'luces', 'estrella'];

if(in_array($decoracion, $decNavidad, true)) {
    $_SESSION['decoracion'] = $decoracion;
}

$decoracionAprobada = $_SESSION['decoracion'] ?? 'árbol';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>
    
    <p>Decoración seleccionada: <?php echo htmlspecialchars($decoracionAprobada, ENT_QUOTES, 'UTF-8'); ?> </p>
    <p>
        <a href='decoracion.php?decoracion=arbol'>Árbol</a>
        <a href='decoracion.php?decoracion=luces'>Luces</a>
        <a href='decoracion.php?decoracion=estrella'>Estrella</a>
    </p>

</body>
</html>