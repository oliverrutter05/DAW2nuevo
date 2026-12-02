<?php

session_start();
$_SESSION['visitas'] = ($_SESSION['visitas'] ?? 0) + 1;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
</head>
<body>
    
    <p> Número de visitas: <?php echo (int)$_SESSION['visitas']; ?> </p>

</body>
</html>