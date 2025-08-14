<?php

include("conexion.php");

$username = $_POST['username'];
$token = $_POST['token'];

$cursor = mysqli_query($link, "UPDATE `usuarios` SET `fecha_fin` = NOW() WHERE `usuario` = '$username' AND token = '$token'");

echo 'Insertado';
echo '<script> alert("insertado"); </script>';

?>