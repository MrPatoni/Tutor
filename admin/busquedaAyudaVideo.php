<?php
session_start();
if (isset($_SESSION['username'])) {
    $user = $_SESSION['username'];
//echo '<script> onStart(); </script>';
} else {
    echo '<script> location.reload(); </script>';
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link href='../images/mapache.png' rel='shortcut icon' type='image/png'/>
        
        <title>Clicks en Ayuda</title>

        <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <script src="../bootstrap/js/jquery.min.js" type="text/javascript"></script>
        <script src="../bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

        <!-- ESTILOS -->
        <link href="estilos.css" rel="stylesheet">
        
        <!-- SCRIPTS JS-->
        <script src="peticionAyudaVideo.js" type="text/javascript"></script>
        
    </head>
    <body>
        <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#"><b> Sistema Tutor Inteligente </b></a>
                </div>
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a><span class="glyphicon glyphicon-user" ></span> <?php echo $user; ?></a></li>
                        <li><a href="busquedaCamara.php"><span class="glyphicon glyphicon-search"></span>&nbspCÁMARA</a></li>
                        <li><a href="busquedaAdivina.php"><span class="glyphicon glyphicon-search"></span>&nbspNo. CLICKS ADIVINA</a></li>
                        <li><a href="busquedaEleccion.php"><span class="glyphicon glyphicon-search"></span>&nbspNo. CLICKS</a></li>
                        <li><a href="busquedaAyuda.php"><span class="glyphicon glyphicon-search"></span>&nbspNo. CLICKS AYUDA</a></li>
                        <li class="active"><a href="busquedaAyudaVideo.php"><span class="glyphicon glyphicon-search"></span>&nbspNo. CLICKS VIDEO</a></li>
                        <li><a href="busquedaUsuarios.php"><span class="glyphicon glyphicon-search"></span>&nbspUSUARIOS</a></li>
                        <li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span>&nbspSALIR</a></li>
                    </ul>
                </div>  
            </div>
        </nav>


        <div align="center" class="alert alert-info">
            <h2>Buscador en Tiempo Real - Contador de Clicks al Pedir Ayuda en Video</h2>
        </div>


        <section>
            <input type="text" name="busqueda" id="busqueda" placeholder="Buscar...">
        </section>

        <section id="tabla_resultado">
            <!-- AQUI SE DESPLEGARA NUESTRA TABLA DE CONSULTA -->
        </section>

    </body>
</html>


