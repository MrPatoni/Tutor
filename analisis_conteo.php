<?php

//Configuracion de la conexion a base de datos
include('conexion.php');

session_start();
ob_start();
$user = $_POST['alumnos'];
$token = $_POST['token'];

//consulta todos los empleados
$sql = mysqli_query($link, "SELECT Count(*) as total 
FROM detecta 
WHERE username = 
          '$user' AND token = '$token' AND
          `upper_face`='AU2' AND `lower_face`='AU12' 
          OR 
          '$user' AND token = '$token' AND
          `upper_face`='AU1' AND `lower_face`='AU12'
          OR 
          '$user' AND token = '$token' AND
          `upper_face`='AU4' AND `lower_face`='AU25'
          OR 
          '$user' AND token = '$token' AND
          `upper_face`='AU4' AND `lower_face`='AU26'
");
//    echo $sql; 
//muestra los datos consultados
while ($row = mysqli_fetch_array($sql)) {
    //`upper_face`, `lower_face`
    echo $row['total'];
}

?>