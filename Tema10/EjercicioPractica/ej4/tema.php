<?php

session_start();

$temasPermitidos = ['claro', 'oscuro'];
$temaRecibido = $_GET['tema'] ?? null;

if(in_array($temaRecibido, $temasPermitidos, true)) {
    $_SESSION['tema'] = $temaRecibido;
}

$temaActual = $_SESSION['tema'] ?? 'claro';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
</head>
<body>
    
    <p>Tema actual: <?php echo htmlspecialchars($temaActual, ENT_QUOTES, 'UTF-8'); ?> </p>
    <p>
        <a href='tema.php?tema=claro'>Color claro</a>
        <a href='tema.php?tema=oscuro'>Color oscuro</a>
    </p>

</body>
</html>