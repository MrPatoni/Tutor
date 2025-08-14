<?php
session_start();
if (isset($_SESSION['sesion_exito'])) {
    $user = $_SESSION['sesion_exito'];
//echo '<script> onStart(); </script>';
    
    //New    
    $ejercicio = $_SESSION['ejercicio'];
    $token = $_SESSION['token'];
    
} else {
    echo '<script> location.reload(); </script>';
}
?>

<!DOCTYPE html>
<html lang="es-MX">
    <head>        
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link href='../images/mapache.png' rel='shortcut icon' type='image/png'/>
        
        <title>.:: Cámara ::.</title>
<!--        
        <link href="Content/bootstrap.css" rel="stylesheet" />
        <script src="Scripts/jquery-1.9.1.js"></script>
        <script src="Scripts/bootstrap.js"></script>-->

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap-theme.min.css">
        <script src="https://code.jquery.com/jquery-3.1.0.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>
        <script src="https://download.affectiva.com/js/3.1/affdex.js"></script>

        <link href="Estilos.css" rel="stylesheet" type="text/css"/>
        <script src="../sweetalert.min.js" type="text/javascript"></script>
        <link href="../sweetalert.css" rel="stylesheet" type="text/css"/>
        
    </head>
    <body id="body" onload="onStart()">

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
                                                
<!--                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $ejercicio; ?></a></li>
                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $token; ?></a></li>-->
                        
                        <li><a href="#" onclick="salir()"><span class="glyphicon glyphicon-log-out"></span> SALIR</a></li>
                    </ul>
                </div>  
            </div>
        </nav>


        <div align="center" style="background-color:#01A9DB">
            <br>
            <h2 style = "color: white">&nbsp&nbsp Unidades de Acción Facial: <span  id="estado_facial"> 00-00</span> </h2> 
            <br>
        </div>
        <div>
            <h1 align="center" class="strokeFunny">
                <br>
                Tamaxtil está ejecutando un proceso en segundo plano, 
                <br>
                <br>
                por favor no cierres esta ventana.
            </h1 >
        </div>
        <div align="center" >
            <div aling="center">
                <img src="../images/videogif.gif" width="284" height="230.75" alt=""/>
            </div>
            <form>
                <input type="hidden" class="col-md-8" id="affdex_elements" style="width:10px; height:10px;">
                <input type="hidden" id="results" style="word-wrap:break-word;">
            </form>

        </div>

        <div align="center">

            <!-- Buttons to control the detector process -->
<!--            
            <button align="center" class="btn-lg" id="start" onclick="onStart()">Iniciar</button>
            <button align="center" class="btn-lg" id="stop" onclick="onStop();clearInterval(inter);">Parar</button>
            <button align="center" class="btn-lg" id="reset" onclick="onReset()">Reiniciar</button>-->

        </div>
        
        
        
        <script type="text/javascript">
            repite();
            var box = null;
            var detector = null;
            var inter;
            var divRoot = $("#affdex_elements")[0];
            var width = 640;
            var height = 480;
            var faceMode = affdex.FaceDetectorMode.LARGE_FACES;
            detector = new affdex.CameraDetector(divRoot, width, height, faceMode);
            detector.detectAllEmotions();
            detector.detectAllExpressions();
            detector.detectAllEmojis();
            detector.detectAllAppearance();
            detector.addEventListener("onInitializeSuccess", function () {
                repite();
                log('#logs', "Detector iniciado");
                $("#face_video_canvas").css("display", "block");
                $("#face_video").css("display", "none");
            });
            detector.addEventListener("onWebcamConnectSuccess", function () {
                log('#logs', "");
            });
            detector.addEventListener("onWebcamConnectFailure", function () {
                log('#logs', "");
                console.log("");
            });
            detector.addEventListener("onStopSuccess", function () {
                log('#logs', "");
                $("#results").html("");
            });
            detector.addEventListener("onImageResultsSuccess", function (faces, image, timestamp) {
                $('#results').html("");

                if (faces.length > 0) {
                    log('#results', "" + JSON.stringify(faces[0].expressions, function (key, val) {
                        return val.toFixed ? Number(val.toFixed(0)) : val;
                    }));
                }
            });
            function drawFeaturePoints(img, featurePoints) {
                var contxt = $('#face_video_canvas')[0].getContext('2d');
                var hRatio = contxt.canvas.width / img.width;
                var vRatio = contxt.canvas.height / img.height;
                var ratio = Math.min(hRatio, vRatio);
                contxt.strokeStyle = "#FFFFFF";
                for (var id in featurePoints) {
                    contxt.beginPath();
                    contxt.arc(featurePoints[id].x,
                            featurePoints[id].y, 2, 0, 2 * Math.PI);
                    contxt.stroke();
                }
            }
            function log(node_name, msg) {
                $(node_name).append("<span>" + msg + "</span><br />")
            }
            function onStart() {
                if (detector && !detector.isRunning) {
                    detector.start();
                }
            }
            function onStop() {
                log('#logs', "");
                if (detector && detector.isRunning) {
                    detector.removeEventListener();
                    detector.stop();
                }
            }
            ;
            function onReset() {
                log('#logs', "");
                if (detector && detector.isRunning) {
                    detector.reset();
                    $('#results').html("");
                }
            }
            ;
            function mostrar() {
                var m = "" + document.getElementById("results").innerText;
                var t;
                t = m.replace("{", "");
                t = t.replace("}", "");
                t = t.replace(/"/g, "");
                t = t.replace(/:/g, ",");
                var array = t.split(",");
                //-------------------------------------------------------------------------------------
                //Upper Face Variables
                
                var Au1 = (0 + array[3]);
                var Au2 = (0 + array[5]);
                var Au4 = (0 + array[7]);
                
                //Lower Face Variables
                var Au12 = (0 + array[41]);
                var Au25 = (0 + array[23]);
                var Au26 = (0 + array[33]);
                var n1 = "";
                var n2 = "";
                
                
                //Upper face conditions
                
                if (Au1 > Au2 && Au1 > Au4) {
                    n1 = "AU1";
                } else if (Au2 > Au1 && Au2 > Au4) {
                    n1 = "AU2";
                } else if (Au4 > Au1 && Au4 > Au2) {
                    n1 = "AU4";
                } else {
                    n1 = "";
                }
                //Lower face conditions
                if (Au12 > Au25 && Au12 > Au26) {
                    n2 = "AU12";
                } else if (Au25 > Au12 && Au25 > Au26) {
                    n2 = "AU25";
                } else if (Au26 > Au12 && Au26 > Au25) {
                    n2 = "AU26";
                } else {
                    n2 = "";
                }
                // username
                var user = '<?php echo $user; ?>';
                
                // token
                var token = '<?php echo $token; ?>';
                
                //Send data
                $.ajax({url: "insertar.php",
                    cache: false, type: "POST",
                    data: {upper_face: n1, lower_face: n2, username: user, token:token}, success:
                            function (result) {}});

                ////DATOS A MOSTRAR
                document.getElementById("estado_facial").innerHTML = n1 + "-" + n2;
            }
            ;
            function guardar() {
                var m = "" + document.getElementById("results").innerText;
                var t;
                t = m.replace("{", "");
                t = t.replace("}", "");
                t = t.replace(/"/g, "");
                t = t.replace(/:/g, ",");
                var array = t.split(",");
                alert("" + array[1]);
            }
            ;

            function repite() {
                inter = setInterval(mostrar, 5000); //multiplicas la cantidad de segundos por mil
            }
            ;

            function fechaFin() {
                var user = '<?php echo $user; ?>';
                var token = '<?php echo $token; ?>';
                $.ajax({url: "registroFin.php",
                    cache: false, type: "POST",
                    data: {username: user, token:token}, success:
                            function (result) {}});
            }
            ;
            
            // Funcion de salir sin concluir el ejercicio 
             function salir() {
                swal({
                    title: "¿Estás seguro en salir?",
                    text: "Piénsalo bien, sí has concluido adelante, pero si aún te falta es mejor no salir. ",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Sí, estoy seguro!",
                    closeOnConfirm: false
                },
                        function () {
                            //miCamara.close();
                            fechaFin();
                            //href="cerrarsesion.php";
                            window.location = "logout.php";
                            //swal("Accion realizada!", "Que tengas un exelente dia.", "success");
                        });
            }

        </script>
        <footer class="footer">
            <div class="container">
                <br>
                <center>
                    <i>Juventud de hoy, tecnología del mañana.</i>
                    <br> 
                    ITS Teziutlán - <?php echo date('Y'); ?> ©
                </center>
            </div>
            <br>
        </footer>
    </body>
</html>