<!DOCTYPE html>
<html lang="es-MX">
    <head>   
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link href='../images/mapache.png' rel='shortcut icon' type='image/png'/>
        
        <title>Login</title>

        <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

        <link rel="stylesheet" href="../bootstrap/css/style_logeo.css">
        <link href="../sweetalert.css" rel="stylesheet" type="text/css"/>
        <script src="../sweetalert.min.js" type="text/javascript"></script>

        <script src="../bootstrap/js/jquery.min.js" type="text/javascript"></script>
        <script src="../bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

    </head>
    <body>

        <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">
                    
                    <a class="navbar-brand" href="#">
                        <img src="../images/videogif.gif" width="30" height="30" alt="" />
                    </a>
                    
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#"><b> Sistema Tutor Inteligente </b></a>
                </div>
                <div class="collapse navbar-collapse" id="myNavbar">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="../index.php"><span class="glyphicon glyphicon-user" ></span>LOGIN</a></li>

                    </ul>
                </div>  
            </div>
        </nav>


        <!-- PANTALLA DE LOGUEO -->
        <!-- Top content -->
        <div class="login-page">            
            <div>
                <video src="../videos_login/Nuevo_Video_Introductorio.MP4" autoplay loop muted></video>  
            </div>
            <div class="form">

                <div class="form-top">
                    <div class="form-top-left">
                        <!--<h3 align="left">.:: Sistema Tutor Inteligente ::.</h3>-->
                        <!-- -->
                        <!--<div class="row" align="center">-->
                        <!-- <img  align="left" src="bootstrap/img/aqui.gif" height="57" width="112"> -->
                        <!--</div >-->
                        <!-- -->
                        <h4 align="center">Iniciar sesión - Administrador</h4>
                    </div>
                    <div class="form-top-right">
                        <i class="fa fa-key"></i>
                    </div>
                </div>
                <div class="form-bottom">
                    <form role="form" name="login" action="../admin/login.php" method="post">
                        <div class="form-group">
                            <input type="text" id="username" name="username" placeholder="Usuario..." class="form-username form-control" required="required">
                        </div>
                        <div class="form-group">
                            <input type="password" id="password" name="password" placeholder="password..." class="form-username form-control" required="required">
                        </div>
                        <button type="submit" class="btn btn-default" onclick="javascript:muestraEscenario()">Iniciar Sesión</button>
                    </form>

                </div> 
                <!-- <hr> -->


                <!--<hr>-->



            </div> 
        </div>



    </body>
</html>