<!DOCTYPE html>
<html>

    <head>
        <!-- Required meta tags always come first --> 
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link href="images/mapache.png" rel='shortcut icon' type='image/png'/>
        
        <title>Login</title>

        <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

        <link rel="stylesheet" href="bootstrap/css/style_logeo.css">
        <link href="sweetalert.css" rel="stylesheet" type="text/css"/>
        <script src="sweetalert.min.js" type="text/javascript"></script>

        <script src="bootstrap/js/jquery.min.js" type="text/javascript"></script>
        <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

    </head>

    <body>

        <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">

                    <a class="navbar-brand" href="#">
                        <img src="images/videogif.gif" width="30" height="30" alt="" />
                    </a>

                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                        <span class="icon-bar">                  </span>
                    </button>
                    <a class="navbar-brand" href="#"> 
                        <b> Sistema Tutor Inteligente </b></a>
                </div>
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav navbar-right">
                        <!--<li><a href="nivel/index.php"><span class="glyphicon glyphicon-list-alt"></span> NIVEL</a></li>-->
                        <li><a href="resultados/index.php"><span class="glyphicon glyphicon-list-alt"></span> RECORD</a></li>
                        <li><a href="javascript: acerca(); "><span class="glyphicon glyphicon-user" ></span> ACERCA DE...</a></li>
                        <li><a href="admin/index.php"><span class="glyphicon glyphicon-log-out"></span> ADMINISTRADOR</a></li>
                    </ul>
                </div>  
            </div>
        </nav>
        <!-- PANTALLA DE LOGUEO -->
        <!-- Top content -->

        <div class="login-page">            
            <div>
                <video src="videos_login/Nuevo_Video_Introductorio.MP4" autoplay loop muted></video>  
            </div>
            <div class="form">

                <h2 class="message" > <b>Iniciar sesión</b></h2>
                <br>
                <form role="form" method="post" class="login-form" action = "autenticacion.php">

                    <input class="form-control" style=" background-color: white" type="text/plain" placeholder="Usuario" name="username" required/>

                    <div class="form-group">

                        <select class="form-control" id="Ejercicio" name="Ejercicio" required="required">
                            <option align="center" value="Euler">Euler</option>
                            <option align="center" value="Euler_Mejorado">Euler_Mejorado</option>
                            <option align="center" value="Runge_Kutta">Runge-Kutta</option>
                        </select>

                    </div>

                    <TABLE  style="margin: 0 auto;">
                        <TR>
                            <TD style="
                                padding-top: 10px;
                                width:20px;">
                                <input  type="checkbox" value="Activar" name="camara" id="camara"  checked>
                            </TD>
                            <TD>Permitir análisis facial</TD> 
                        </TR>

                    </TABLE>

                    <button class="btn-default btn-group-xs">Aceptar</button>

                </form>

            </div>
        </div>



        <script languaje='javascript' type='text/javascript'>
            function acerca() {
                swal({
                    title: "Acerca de…",
                    text: "Sistema Tutor inteligente,\n\
         \nTamaxtil (“El Profe”, en lengua náhuatl), \n\
         \npara enseñar los temás de métodos numéricos:\n\
         \nEuler,\n\
         \nEuler Mejorado y \n\
         \nRunge-Kutta.",
//                    imageUrl: "images/mapache1.png",
                    imageUrl: "images/mapache.png",
                    confirmButtonText: "Continuar",
                    closeOnConfirm: false
                }, function () {
                    swal(
                            "Instituto Tecnológico Superior de Teziutlán,\n\
         Puebla, México. \n\ 2018",
                            "Desarrolladores de la carrera en Ingeniería en Sistemas Computacionales:\n\
         \nJosé Luis Patoni Nieves \
         \nJuan Carlos Bravo Pérez \n\
         \nAsesor: Dr. Gustavo Padrón Rivera \
         \nemail: gustavo.padron@itsteziutlan.edu.mx",
                            "success");
                });
            }
            ;
        </script>
    </body>
</html>