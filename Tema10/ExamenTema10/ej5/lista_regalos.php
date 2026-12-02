<?php

$error = $_SESSION['error'] ?? null;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
</head>
<body>
    
    <?php if($error): ?>
        <p>Lista vacía</p>
    
    <?php endif; ?>
    <ul>
        <li> <?php echo htmlspecialchars($_SESSION['regalo'], ENT_QUOTES, 'UTF-8'); ?> </p>
    </ul>

</body>
</html>