<?php

session_start();

$_SESSION['nombre'] = $_SESSION['nombre'] ?? '';
$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;


$decoracion = $_GET['decoracion'] ?? '';
$decNavidad = ['arbol', 'luces', 'estrella'];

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
    <title>Ejercicio 10</title>
</head>
<body>
    
    <p>Nombre: <?php echo htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8'); ?> </p>
    <p>Número de visitas: <?php echo (int)$_SESSION['visitas']; ?> </p><br>
    <p>Decoración:<?php echo htmlspecialchars($decoracionAprobada, ENT_QUOTES, 'UTF-8'); ?> </p>
    <p>
        <a href='panel_navidad.php?decoracion=arbol'>Árbol</a>
        <a href='panel_navidad.php?decoracion=luces'>Luces</a>
        <a href='panel_navidad.php?decoracion=estrella'>Estrella</a>
    </p>
    <
    <a href='logout.php'>Logout</a>

</body>
</html>
