<?php
session_start();
if (isset($_SESSION['sesion_exito'])) {
    $username = $_SESSION['sesion_exito'];
    $activar_camara = $_SESSION['activar_camara'];
    
//New    
    $ejercicio = $_SESSION['ejercicio'];
    $token = $_SESSION['token'];
    
} else {
    echo '<script> window.location ="../index.php"; </script>';
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">
        <link href='../images/mapache.jpg' rel='shortcut icon' type='image/png'/>
        <title>Estatus</title>
        <!-- Font Awesome -->
        <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">-->
        <!-- Bootstrap core CSS -->
        <!--<link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">-->
        <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <!-- Material Design Bootstrap -->
        <link href="../bootstrap/css/mdb.min.css" rel="stylesheet">
        <!-- Your custom styles (optional) -->
        <link href="../bootstrap/css/style.min.css" rel="stylesheet">
        <link href="bootstrap/css/estilos.css" rel="stylesheet" type="text/css"/>
        <!-- SCRIPTS -->
        <!-- JQuery -->
        <!--<script type="text/javascript" src="../bootstrap/js/jquery.min.js"></script>-->
        <script src="../bootstrap/js/jquery.min.js" type="text/javascript"></script>
        <!-- Bootstrap tooltips -->
        <script type="text/javascript" src="../bootstrap/js/popper.min.js"></script>
        <!-- Bootstrap core JavaScript -->
        <script type="text/javascript" src="../bootstrap/js/bootstrap.min.js"></script>
        <!-- MDB core JavaScript -->
        <script type="text/javascript" src="../bootstrap/js/mdb.min.js"></script>
        <!-- SCRIPTS JS-->
    </head>
    <body class="grey lighten-3" onload="Graficos()">
        <!--Main layout-->
        <div class="container-fluid mt-2">
            <!--Main Navigation-->
            <header>
                <!-- Navbar -->
                <nav class="navbar navbar-default">
                    <div class="container-fluid">
                        <div class="navbar-header">
                            
                            <a class="navbar-brand" href="#">
                        <img src="../images/videogif.gif" width="30" height="30" alt="" />
                    </a>
<!--                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                                <span class="icon-bar"></span>
                            </button>-->
                            <a class="navbar-brand" href="#"><b> Sistema Tutor Inteligente </b></a>
                        </div>
                        <div class="collapse navbar-collapse" id="myNavbar">
                            <ul class="nav navbar-nav navbar-right">
                                <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $username; ?></a></li>
                                <!--<li><a href="cerrarsesion.php"><span class="glyphicon glyphicon-log-out"></span> SALIR</a></li>-->
                            
                                 
<!--                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $ejercicio; ?></a></li>
                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $token; ?></a></li>-->

                            </ul>
                        </div>  
                    </div>
                </nav>
                <!-- Navbar -->
            </header>
            <!--Main Navigation-->
            <!--Grid row-->
            <div class="row wow fadeIn">
                <!--Grid column-->
                <div class="col-md-9 mb-4">
                    <!--Card-->
                    <div class="card">
                        <!--Card content-->
                        <div class="card-body">
                            <canvas id="myChart"></canvas>
                        </div>
                    </div>
                    <!--/.Card-->
                </div>
                <!--Grid column-->
                <!--Grid column-->
                <div class="col-md-3 mb-4">
                    <!--<br>-->
                    <!--Card-->
                    <div class="card mb-4"> 
                        <!-- Card header -->
                        <div class="card-header text-center"> 
                            <!--Gráfico circular-->
                        </div> 
                        <!--Card content-->
                        <div align="center" class="card-body">
                            <h3 align="center">Usuario: <?php echo $username; ?> </h3>
                            <h4 align="center"> Inicio </h4>                            
                            <h4 id="inicio"> 0 </h4>
                            <h4 align="center"> Fin </h4>
                            <h4 id="fin"> 0 </h4>
                            <br>
                        </div>
                    </div>
                    <!--/.Card-->
                    <!--<br>-->
                    <!--Panel-->
                    <div class="card border-info mb-4">
                        <div class="card-header" align="center">Nota</div>
                        <div class="card-body">
                            <h5 align="justify" >  Puedes modificar la gráfica rosquilla, al dar click en los nombres de cada dato. </h5>
                            <!--<p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>-->
                        </div>
                    </div>
                    <!--/.Panel-->
                    <!--<br>-->
                    <!--Card-->
                    <div class="card mb-4 ">
                        <!-- Card header -->
                        <div class="card-header text-center">Gráfico rosquilla</div>
                        <!--Card content-->
                        <div class="card-body">
                            <canvas id="doughnutChart"></canvas>
                        </div>
                    </div>
                    <!--/.Card-->
                    <!--/.Card-->
                </div>
                <!--Grid column-->
                <div align="center" class="card mb-4 ">
                    <button type="button" class="btn btn-success" onclick="finalizar()"> <h6>Concluir</h6>
                    </button>
                </div>
            </div>
            <!--Grid row-->
            <!------el bueno-->
            <!--Main layout-->
            <!--Footer-->
            <footer class="footer">
                <div class="container">
                    <br>
                    <center>
                        <div class="footer-copyright py-3">
                            <i>Juventud de hoy, tecnología del mañana.</i>
                            <br> 
                            © <?php echo date('Y'); ?>  Copyright:
                            <a href="#" target="_blank"> ITS Teziutlán </a>
                        </div>
                        <!--/.Copyright-->
                    </center>
                </div>
                <br>
            </footer>
            <!--/.Footer-->
        </div>

        <!--         Initializations 
        <script type="text/javascript">
        // Animations initialization
        new WOW().init();
        </script>-->

        <!-- Charts -->
        <script language="javascript" type="text/javascript">

            function Graficos() {
                document.getElementById("inicio").innerHTML = inicio;
                document.getElementById("fin").innerHTML = fin;
                actualizarGrafica1();
                actualizarGrafica3();
            }

            var user = '<?php echo $username; ?>';
            var token = '<?php echo $token; ?>';
            
            var adivina = 0;
            var totalClicks = 0;
            var clicksAyuda = 0;
            var clicksVideo = 0;
            var inicio = 0;
            var fin = 0;
            //////////////////////////////////////////////////////////////////////////
            $.ajax({
                url: 'adivina.php',
                type: 'POST',
                dataType: 'html',
                data: {alumnos: user, token:token}
            }).done(function (resultado)
            {
                // alert(resultado);
                adivina = resultado;

            });
            //////////////////////////////////////////////////////////////////////////
            $.ajax({
                url: 'totalClicks.php',
                type: 'POST',
                dataType: 'html',
                data: {alumnos: user, token:token}
            }).done(function (resultado)
            {
                // alert(resultado);
                totalClicks = resultado;

            });
            //////////////////////////////////////////////////////////////////////////
            $.ajax({
                url: 'clicksAyuda.php',
                type: 'POST',
                dataType: 'html',
                data: {alumnos: user, token:token}
            }).done(function (resultado)
            {
                // alert(resultado);
                clicksAyuda = resultado;
            });
            //////////////////////////////////////////////////////////////////////////
            $.ajax({
                url: 'clicksVideo.php',
                type: 'POST',
                dataType: 'html',
                data: {alumnos: user, token:token}
            }).done(function (resultado)
            {
                // alert(resultado);
                clicksVideo = resultado;

            });
            //////////////////////////////////////////////////////////////////////////
            $.ajax({
                url: 'inicio.php',
                type: 'POST',
                dataType: 'html',
                data: {alumnos: user, token:token}
            }).done(function (resultado)
            {
                // alert(resultado);
                inicio = resultado;

            });
            //////////////////////////////////////////////////////////////////////////
            $.ajax({
                url: 'fin.php',
                type: 'POST',
                dataType: 'html',
                data: {alumnos: user, token:token}
            }).done(function (resultado)
            {

                fin = resultado;

            });

            function actualizarGrafica1() {
                // Line
                var ctx = document.getElementById("myChart").getContext('2d');

                var myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ["Veces que Adivina ", "Total de Clicks en Ejercicios ", "Total de Clicks en Ayuda ", "Total de Clicks en Video "],
                        datasets: [{
                                label: 'Resultados en Tamaxtil',
                                data: [parseFloat(adivina), parseFloat(totalClicks), parseFloat(clicksAyuda), parseFloat(clicksVideo)],
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.2)',
                                    'rgba(75, 192, 192, 0.2)',
                                    'rgba(255, 159, 64, 0.2)',
                                    'rgba(60, 60, 60, 0.2)'
                                ],
                                borderColor: [
                                    'rgba(255,99,132,1)',
                                    'rgba(75, 192, 192, 1)',
                                    'rgba(255, 159, 64, 1)',
                                    'rgba(30, 30, 30, 1)'
                                ],
                                borderWidth: 1
                            }]
                    },
                    options: {
                        scales: {
                            yAxes: [{
                                    ticks: {
                                        beginAtZero: true
                                    }
                                }]
                        }
                    }
                });

            }

            function actualizarGrafica3()
            {
                //doughnut
                var ctxD = document.getElementById("doughnutChart").getContext('2d');
                var myLineChart = new Chart(ctxD, {
                    type: 'doughnut',
                    data: {
                        //labels: ["Red", "Green", "Yellow", "Grey"],
                        labels: ["Veces que Adivina ", "Total de Clicks en Ejercicios ", "Total de Clicks en Ayuda ", "Total de Clicks en Video "],
                        datasets: [
                            {
                                data: [parseFloat(adivina), parseFloat(totalClicks), parseFloat(clicksAyuda), parseFloat(clicksVideo)],
                                backgroundColor: ["#F7464A", "#46BFBD", "#FDB45C", "#4D5360"],
                                hoverBackgroundColor: ["#FF5A5E", "#5AD3D1", "#FFC870", "#616774"]
                            }
                        ]
                    },
                    options: {
                        responsive: true
                    }
                });
            }

            function finalizar() {
                //    miCamara.close();
                window.location = "../cerrarsesion.php";
                //window.location ="../index.php";
            }

        </script>

    </body>

</html>