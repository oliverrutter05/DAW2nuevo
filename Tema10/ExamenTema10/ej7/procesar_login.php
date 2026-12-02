<?php

session_start();

$usuario = $_POST['usuario'] ?? '';
$clave = $_POST['clave'] ?? '';
$rol = $_POST['rol'] ?? '';

if($rol === 'elfo' && $clave === 'navidad2026') {

    session_regenerate_id();
    $_SESSION['usuario_id'] = 25;
    $_SESSION['nombre'] = 'Nicolás';
    $_SESSION['rol'] = 'elfo';

    header('Location: taller.php');
    exit;
}

header('Location: login.php?error=1');
exit;

?>


