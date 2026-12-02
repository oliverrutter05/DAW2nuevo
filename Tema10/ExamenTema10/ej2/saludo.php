<?php

session_start();
$_SESSION['invitado'] = $_SESSION['invitado'] ?? 'invitado';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 2</title>
</head>
<body>
    
    <p>Feliz Navidad, <?php echo htmlspecialchars($_SESSION['invitado'], ENT_QUOTES, 'UTF-8'); ?> </p>

</body>
</html>