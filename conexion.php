<?php

//conexion a la base de datos
$server = "localhost";
$dbuser = "gelatina123";
$dbpass = "gelatina456";
$database = "tutor";


// Conectar a la base de datos
$link = mysqli_connect($server, $dbuser, $dbpass) or die('Error en la conexion');

mysqli_select_db($link, $database) or die('No se selecciono base de datos');

mysqli_query($link, "SET NAMES 'utf8'");

return $link;
?>