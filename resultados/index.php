<!DOCTYPE html>
<html>

    <head>
        <!-- Required meta tags always come first --> 
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link href='../images/mapache.png' rel='shortcut icon' type='image/png'/>
        <title>Posiciones</title>

        <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

        <script src="../bootstrap/js/jquery.min.js" type="text/javascript"></script>
        <script src="../bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

        <!-- SCRIPTS JS-->
        <script src="../resultados/peticionPuntuacion.js" type="text/javascript"></script>

    </head>

    <body>

        <style>
            body {

                /* Ubicación de la imagen */

                background-image: url(../images/posicion.jpg);

                /*background-color: black;*/

                /* Para dejar la imagen de fondo centrada, vertical y
                
                horizontalmente */

                background-position: center center;

                /* Para que la imagen de fondo no se repita */

                background-repeat: no-repeat;

                /* La imagen se fija en la ventana de visualización para que la altura de la imagen no supere a la del contenido */

                background-attachment: fixed;

                /* La imagen de fondo se reescala automáticamente con el cambio del ancho de ventana del navegador */

                background-size: cover;

                /* Se muestra un color de fondo mientras se está cargando la imagen
                
                de fondo o si hay problemas para cargarla */

                background-color: #66999;

            }

            @font-face {
                font-family:'Arcade';
                src: url('../resultados/Arcade.ttf') format('truetype');
                font-weight: normal;
                font-style: normal;
                font-strecht: condensed;
                unicode-range: "U+0-10FFFF";
            }

            .Arcade {
                font-family: 'Arcade';
            }

            h3.a {text-shadow: 0 0 0.2em #8F7}
            h3.b {text-shadow: 0 0 0.2em #F87, 0 0 0.2em #F87}
            h3.c {text-shadow: 0 0 0.2em #87F, 0 0 0.2em #87F,0 0 0.2em #87F}

        </style>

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
                        <li><a href="../index.php"><span class="glyphicon glyphicon-user"></span>LOGIN</a></li>
                    </ul>
                </div>  
            </div>
        </nav>


        <div align="center" class="alert alert-default ">
            <h1 class="Arcade" style="color:#000000";>
                Tabla de Posiciones
            </h1>
        </div>

        <div class="conteiner" align="center" >

            <section align="center" class="container-fluid col-lg-12" id="tabla_resultado">
                <!-- AQUI SE DESPLEGARA NUESTRA TABLA DE CONSULTA -->
            </section>

        </div>

    </body>

</html>