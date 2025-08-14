<?php

include '../conexion.php';

$upper_face = $_POST['upper_face'];
$lower_face = $_POST['lower_face'];
$username = $_POST['username'];
$token = $_POST['token'];

setlocale(LC_TIME, "es_MX.UTF-8");
$tiempo = strftime("%d-%m-%y %H:%M:%S", time());

$cursor = mysqli_query($link, "INSERT INTO `detecta` (`upper_face`, `lower_face`, `username`,`token`,`tiempo`) values('$upper_face','$lower_face','$username','$token',NOW());");
?>