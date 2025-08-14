<?php

include("conexion.php");

$clicks = $_POST['clics'];
$username = $_POST['username'];
$actividad = $_POST['actividad'];
$token = $_POST['token'];

$cursor = mysqli_query($link, "UPDATE `clicksayudavideo` SET `clicks`='$clicks' WHERE `username` = '$username' AND token = '$token'");


echo 'Insertado';

echo '<script> alert("insertado"); </script>';
?>