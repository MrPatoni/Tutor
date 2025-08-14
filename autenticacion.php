<?php

if (!empty($_POST)) {

    include "conexion.php";

    $username = $_POST['username'];
    $Ejercicio = $_POST['Ejercicio'];
    
    $camara = $_POST['camara'];
        
    $no_activa = "no_activa";
    
//Token - hora y usuario    
$hora = date('H:i');
$session_id = $username;
$token = hash('sha256', $hora.$session_id);
$idToken = substr($token, -6);
    

    $sql = "INSERT INTO usuarios (usuario, token, ejercicio, fecha)
VALUES ('$username','$idToken','$Ejercicio',NOW());";

    $sql .= "INSERT INTO clicksayuda(username, token, clicks, actividad, fecha)
VALUES ('$username','$idToken',0,'$Ejercicio',NOW());";

    $sql .= "INSERT INTO clicks (username, token, clicks, actividad, fecha)
VALUES ('$username','$idToken',0,'$Ejercicio',NOW());";

    $sql .= "INSERT INTO adivina (username, token, eventos, actividad, fecha)
VALUES ('$username','$idToken',0,'$Ejercicio',NOW());";

    $sql .= "INSERT INTO clicksayudavideo (username, token, clicks, actividad, fecha)
VALUES ('$username','$idToken',0,'$Ejercicio',NOW());";


    if (mysqli_multi_query($link, $sql)) {
//echo "New records created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($link);
    }

    if ($username == null) {
        print "<script>alert(\"Acceso invalido.\");window.location='../index.php';</script>";
    } else {

        session_start();
        ob_start();

        $_SESSION['sesion_exito'] = $username;
        $_SESSION['ejercicio'] = $Ejercicio;
        
$_SESSION['token'] = $idToken;
        

        if ($Ejercicio == "Euler") {
            if ($camara == "Activar") {
                $_SESSION['activar_camara'] = $camara;
                print "<script>window.location='euler1.php';</script>";
            } else {
                $_SESSION['activar_camara'] = $no_activa;
                print "<script>window.location='euler1.php';</script>";
            }
        } 
        
        elseif ($Ejercicio == "Euler_Mejorado") {
            if ($camara == "Activar") {
                $_SESSION['activar_camara'] = $camara;
                print "<script>window.location='euler_mejorado1.php';</script>";
            } else {
                $_SESSION['activar_camara'] = $no_activa;
                print "<script>window.location='euler_mejorado1.php';</script>";
            }
        }
        
        elseif ($Ejercicio == "Runge_Kutta") {
            if ($camara == "Activar") {
                $_SESSION['activar_camara'] = $camara;
                print "<script>window.location='runge_kutta1.php';</script>";
            } else {
                $_SESSION['activar_camara'] = $no_activa;
                print "<script>window.location='runge_kutta1.php';</script>";
            }
        }
    }

}
?>

