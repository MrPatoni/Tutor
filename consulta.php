<?php

//Configuracion de la conexion a base de datos
include('conexion.php');

session_start();
ob_start();
$user = $_POST['alumnos'];

//consulta todos los empleados
$sql = mysqli_query($link, "SELECT * FROM detecta WHERE username = '$user' ORDER BY tiempo DESC LIMIT 1;");
//    echo $sql; 
//muestra los datos consultados
while ($row = mysqli_fetch_array($sql)) {
    //`upper_face`, `lower_face`
    echo $row['upper_face'] . '-' . $row['lower_face'];
}
?>