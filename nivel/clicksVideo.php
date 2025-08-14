<?php
/////// CONEXIÓN A LA BASE DE DATOS /////////
include("../conexion.php");


session_start();
ob_start();
$user = $_POST['alumnos'];
$token = $_POST['token'];

//$query="SELECT * FROM `usuarios` ORDER BY `fecha` DESC ";
$query = mysqli_query($link,"SELECT clicks FROM clicksayudavideo WHERE username = '$user' AND token = '$token'");


//muestra los datos consultados
while ($row = mysqli_fetch_array($query)) {
    //`upper_face`, `lower_face`
    echo $row['clicks'];
}

?>

