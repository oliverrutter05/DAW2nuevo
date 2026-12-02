<?php

session_start();

$usuario = $_SESSION['nombre'] ?? '';
$clave = $_SESSION['clave'] ?? '';

if($usuario === 'Ana' && $clave === '1234') {
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = 1;
    $_SESSION['nombre'] = 'Ana';
    $_SESSION['ultimo_acceso'] = time();

    header('Location: panel.php');
    exit;
}

header('Location: login.php');
exit();

?>

