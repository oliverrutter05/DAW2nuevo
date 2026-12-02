<?php

$regalo = $_POST['regalo'] ?? '';
$_SESSION['regalo'] = $regalo;

if(isset($_SESSION['regalo'])) {
    header('Location: lista_regalos.php');
    exit;
}

?>
