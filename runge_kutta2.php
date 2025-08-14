<?php
session_start();
if (isset($_SESSION['sesion_exito'])) {
    $username = $_SESSION['sesion_exito'];
    $activar_camara = $_SESSION['activar_camara'];
    
    //New    
    $ejercicio = $_SESSION['ejercicio'];
    $token = $_SESSION['token'];
} else {
    echo '<script> window.location ="index.php"; </script>';
}
?>

<!DOCTYPE html>
<html lang="es-MX">
    <head>

        <script Language="JavaScript">
            if (history.forward(1)) {
                history.replace(history.forward(1));
            }
        </script>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1, maximum-scale=1, minimum-scale=1, shrink-to-fit=no">
        <meta http-equiv="x-ua-compatible" content="ie=edge">

        <link href='images/mapache.png' rel='shortcut icon' type='image/png'/>

        <title>.: Runge Kutta no.2 :.</title>
        <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

        <link href="sweetalert.css" rel="stylesheet" type="text/css"/>
        <script src="sweetalert.min.js" type="text/javascript"></script>

        <script src="bootstrap/js/jquery.min.js" type="text/javascript"></script>

        <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>

        <link href="bootstrap/css/estilos.css" rel="stylesheet" type="text/css"/>

        <style>
            .modal-backdrop{
                position: relative; 
            }            
        </style>

    </head>

    <body onload="cargarConsulta_Camara()" style="overflow: scroll; padding:0px; margin:0px; background-color:#fff;font-family:'Open Sans',sans-serif,arial,helvetica,verdana">

        <!--
        <h4 id="valor1" style="display:none;"> 0 </h4>    
        <h4 id="valor2" style="display:none;"> 0 </h4>
        <h4 id="valor3" style="display:none;"> 0 </h4>
        <h4 id="valor4" style="display:none;"> 0 </h4>
        -->

        <nav class="navbar navbar-default">

            <div class="container-fluid">

                <div class="navbar-header">
                    <a class="navbar-brand" href="#">
                        <img src="images/videogif.gif" width="30" height="30" alt="" />
                        <!--<img src="images/mapaches.gif" width="30" height="30" alt=""/>-->
                    </a>
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="#"><b> Sistema Tutor Inteligente </b></a>
                </div>

                <div class="collapse navbar-collapse" id="myNavbar">

                    <ul class="nav navbar-nav navbar-right">

                        <!-- Guardar las veces que pide ayuda video -->
                        <li><a data-toggle="modal" href="#myModal" 
                               onclick="
        javascript:GuardaVecesQuePideAyudaVideo();
        reproducir();">
                                <span class="glyphicon glyphicon-question-sign"></span>VIDEO</a></li>

                        <!-- Guardar las veces que pide ayuda -->
                        <li><a data-toggle="modal" data-target=".bs-example-modal-lg" href="#"
                               onclick="
        javascript:GuardaVecesQuePideAyuda();" >
                                <span class="glyphicon glyphicon-question-sign"></span>AYUDA</a></li>

                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $username; ?></a></li>
                        
<!--                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $ejercicio; ?></a></li>
                        <li><a><span class="glyphicon glyphicon-user"></span> <?php echo $token; ?></a></li>-->

                        <li>
                            <a onclick="salir();" href="#" >
                                <!-- //cerrando cámara, al mismo tiempo que cierras esta ventana -->
                                <span class="glyphicon glyphicon-log-out" ></span> SALIR 
                            </a>
                        </li>

                    </ul>

                </div>

            </div>

        </nav>

        <!-- VENTANAS 'MODAL', DIAPOSITIVAS DE AYUDA -->
        <?php
        include('modales/modalRunge_Kutta.php');
        include('modales/modalRunge_Kutta_Video.php');

        include('modales/modalFrustrado.php');

        include('modales/modalEnojado.php');
        include('modales/modalBien.php');

        include('modales/modalSiguiente.php');
        ?>
        <!-- FIN VENTANAS -->

        <!-- TUTOR -->
        <div class="container-fluid ">
            <div class="row">
                <!---->
                <!--<aside class="container-fluid col-xs-12 col-sm-8 col-md-9 col-lg-6" style="width:300px; height:820px; overflow: scroll;">-->
                <aside class="container-fluid col-md-9 col-md-3 mb-4 aside-estilo" style="width:300px; height:960px; overflow: scroll;">  

                    <p>

                    <h4>Resuelve las siguientes preguntas del método de Runge-Kutta:</h4>

                    <form id="form1" name="form1" method="post" action=""> 

                        <div class="form-group" class="col-xs-12 col-sm-8 col-md-9 col-lg-6">
                            <label for="exampleSelect1">¿Cuál es la fórmula de K₁?</label>
                            <select name="a" class="form-control" id="a" 
                                    onchange="
        javascript:cond_1(this.value);
        javascript:clickLink1();
        javascript:GuardarNumeroClicksBD();" >
                                <option selected="selected" id="opt0" value="0">Seleccione su respuesta</option>
                                <option id="aa" name="aa" value="1" >𝑌𝑖 = 𝑌𝑖 + ℎ ∗ 𝑓(𝑋𝑖 ,𝑌𝑖)</option>
                                <option id="ab" name="ab" value="2" >𝑌𝑖+1 = 𝑌𝑖 + ℎ ∗ 𝑓(𝑋𝑖)</option>
                                <option id="ac" name="ac" value="3" >𝑌𝑖+1 = 𝑌𝑖 + ℎ ∗ (𝑌𝑖)</option>
                                <option id="ad" name="ad" value="4" >h * f(Xi, Yi)</option>
                                <option id="ae" name="ae" value="5" >ninguna de las anteriores</option>
                            </select>
                            
                            <div align="center">
                                <span id="a1" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                            
                        </div>

                        <div class="form-group" class="col-xs-12 col-sm-8 col-md-9 col-lg-6">
                            <label for="exampleSelect1">¿Cuál es la fórmula de K₂?</label>
                            <select name="b" class="form-control" id="b" 
                                    onchange="
        javascript:cond_2(this.value);
        javascript:clickLink2();
        javascript:GuardarNumeroClicksBD();" >
                                <option selected="selected" id="opt0" value="0">Seleccione su respuesta</option>
                                <option id="ba" name="ba" value="1">𝑋𝑖+1 = 𝑋𝑖</option>
                                <option id="bb" name="bb" value="2">h * f(Xi + (½ * h), Yi + (½*k1))</option>
                                <option id="bc" name="bc" value="3">1 = 𝑋𝑖 + ℎ</option>
                                <option id="bd" name="bd" value="4">𝑖+1 = 𝑋𝑖 + ℎ</option>
                                <option id="be" name="be" value="5">ninguna de las anteriores</option>
                            </select>
                            
                            <div align="center">
                                <span id="b1" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                            
                        </div>

                        <div class="form-group" class="col-xs-12 col-sm-8 col-md-9 col-lg-6">
                            <label for="exampleSelect1">¿Cuál es la fórmula de K₃?</label>
                            <select name="c" class="form-control" id="c" 
                                    onchange="
        javascript:cond_3(this.value);
        javascript:clickLink3();
        javascript:GuardarNumeroClicksBD();" >
                                <option selected="selected" id="opt0" value="0">Seleccione su respuesta</option>
                                <option id="ca" name="ca" value="1" >𝑌𝑖 = 𝑌𝑖 + ℎ ∗ 𝑓(𝑋𝑖 ,𝑌𝑖)</option>
                                <option id="cb" name="cb" value="2" >h * f(Xi + h, Yi + (½*k2))</option>
                                <option id="cc" name="cc" value="3" >𝑌𝑖+1 = 𝑌𝑖 + ℎ ∗ 𝑓(𝑌𝑖)</option>
                                <option id="cd" name="cd" value="4" >𝑌𝑖+1 = 𝑌𝑖 + ℎ ∗ 𝑓(𝑋𝑖 ,𝑌𝑖)</option>
                                <option id="ce" name="ce" value="5" >ninguna de las anteriores</option>
                            </select>
                            
                            <div align="center">
                                <span id="c1" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                            
                        </div>

                        <div class="form-group" class="col-xs-12 col-sm-8 col-md-9 col-lg-6">
                            <label for="exampleSelect1">¿Cuál es la fórmula de K₄?</label>
                            <select name="d" class="form-control" id="d" 
                                    onchange="
        javascript:cond_4(this.value);
        javascript:clickLink4();
        javascript:GuardarNumeroClicksBD();" >
                                <option selected="selected" id="opt0" value="0">Seleccione su respuesta</option>
                                <option id="da" name="da" value="1">𝑋𝑖+1 = 𝑋𝑖</option>
                                <option id="db" name="db" value="2">𝑋𝑖+1 = 𝑋𝑖 + ℎ</option>
                                <option id="dc" name="dc" value="3">h * f(Xi + h, Yi + k3)</option>
                                <option id="dd" name="dd" value="4">𝑖+1 = 𝑋𝑖 + ℎ</option>
                                <option id="de" name="de" value="5">ninguna de las anteriores</option>
                            </select>
                            
                            <div align="center">
                                <span id="d1" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                            
                        </div>

                        <div class="form-group" class="col-xs-12 col-sm-8 col-md-9 col-lg-6">
                            <label for="exampleSelect1">¿Cuál es la fórmula de Y?</label>
                            <select name="e" class="form-control" id="e" 
                                    onchange="
        javascript:cond_5(this.value);
        javascript:clickLink5();
        javascript:GuardarNumeroClicksBD();" >
                                <option selected="selected" id="opt0" value="0">Seleccione su respuesta</option>
                                <option id="ea" name="ea" value="1">Xi + h, Yi + k3</option>
                                <option id="eb" name="eb" value="2">f(Xi + h, Yi + k3)</option>                             
                                <option id="ec" name="ec" value="3">Yi + 1/6 * (K1 + 2K2 + 2K3 + K4)</option>
                                <option id="ed" name="ed" value="4">h * f(Xi)</option>
                                <option id="ee" name="ee" value="5">ninguna de las anteriores</option>
                            </select>
                            
                            <div align="center">
                                <span id="e1" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                            
                        </div>

                        <hr>

                        <div id="ejemplo" style="display:none;" >

                            <div>
                                <h4>Escenario 2:</h4>
                                Resuelva a través del método de Euler para la siguiente derivada,
                                cuando X<sub>0</sub> = 0 y Y<sub>0</sub> = 1; valor de paso h = 0.1; en un rango de [0, 0.5].
                            </div>

                            <br>

                            <center>
                                <sup>dy</sup>&frasl;<sub>dx</sub> = x - y + 1
                            </center>

                            <div class="form-group">
                                <label for="exampleSelect1">¿Por cuáles valores debes sustituir 𝑓(𝑋𝑖 ,𝑌𝑖)?</label>
                                <select name="f" class="form-control" id="f" 
                                        onchange="
        javascript:cond_6(this.value);
        javascript:clickLink6();
        javascript:GuardarNumeroClicksBD();" >
                                    <option selected="selected" id="opt0" value="#">Seleccione su respuesta</option>
                                    <option id="fa" name="fa" value="1">𝑖+1 = 𝑋𝑖 + ℎ</option>
                                    <option id="fb" name="fb" value="2"> x - y + 1</option>
                                    <option id="fc" name="fc" value="3">𝑋𝑖+1 = 𝑋𝑖 + ℎ</option>
                                    <option id="fd" name="fd" value="4">𝑋𝑖+1 = 𝑋𝑖</option> 
                                    <option id="fe" name="fe" value="5">ninguna de las anteriores</option>
                                </select>
                                
                                <div align="center">
                                <span id="f1" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <span style="display:none;" id="clicks4"></span>

                            <h4>Seleccione:</h4>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de X<sub>1</sub></label>
                                <select id="x1" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_a(this.value);
        javascript:clickLink7();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="0.1">0.1</option>
                                    <option value="0.2">0.2</option>
                                    <option value="0.3">0.3</option>
                                    <option value="0.4">0.4</option>
                                    <option value="0.5">0.5</option>
                                </select>
                                
                                <div align="center">
                                <span id="x11" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de Y<sub>1</sub></label>
                                <select id="y1" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_b(this.value);
        javascript:clickLink8();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="1.000692">1.000692</option>
                                    <option value="1.001361">1.001361</option>
                                    <option value="1.003392">1.003392</option>
                                    <option value="1.004837">1.004837</option>
                                    <option value="1.005867">1.005867</option>
                                </select>
                                
                                <div align="center">
                                <span id="y11" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de X<sub>2</sub></label>
                                <select id="x2" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_c(this.value);
        javascript:clickLink9();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="0.1">0.1</option>
                                    <option value="0.2">0.2</option>
                                    <option value="0.3">0.3</option>
                                    <option value="0.4">0.4</option>
                                    <option value="0.6">0.6</option>
                                </select>
                                
                                <div align="center">
                                <span id="x22" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de Y<sub>2</sub></label>
                                <select id="y2" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_d(this.value);
        javascript:clickLink10();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="1.008361">1.008361</option>
                                    <option value="1.014297">1.014297</option>
                                    <option value="1.018731">1.018731</option>
                                    <option value="1.023798">1.023798</option>
                                    <option value="1.116279">1.116279</option>
                                </select>
                                
                                <div align="center">
                                <span id="y22" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de X<sub>3</sub></label>
                                <select id="x3" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_e(this.value);
        javascript:clickLink11();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="0.1">0.1</option>
                                    <option value="0.2">0.2</option>
                                    <option value="0.3">0.3</option>
                                    <option value="0.4">0.4</option>
                                    <option value="0.5">0.5</option>
                                </select>
                                
                                <div align="center">
                                <span id="x33" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de Y<sub>3</sub></label>
                                <select id="y3" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_f(this.value);
        javascript:clickLink12();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="1.040818">1.040818</option>
                                    <option value="1.053972">1.053972</option>
                                    <option value="1.067311">1.067311</option>
                                    <option value="1.062404">1.062404</option>
                                    <option value="1.070320">1.070320</option>
                                </select>
                                
                                <div align="center">
                                <span id="y33" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de X<sub>4</sub></label>
                                <select id="x4" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_g(this.value);
        javascript:clickLink13();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="0.1">0.1</option>
                                    <option value="0.2">0.2</option>
                                    <option value="0.3">0.3</option>
                                    <option value="0.4">0.4</option>
                                    <option value="0.5">0.5</option>
                                </select>
                                
                                <div align="center">
                                <span id="x44" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de Y<sub>4</sub></label>
                                <select id="y4" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_h(this.value);
        javascript:clickLink14();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="1.040818">1.040818</option>
                                    <option value="1.053972">1.053972</option>
                                    <option value="1.067311">1.067311</option>
                                    <option value="1.070320">1.070320</option>
                                    <option value="2">2</option>
                                </select>
                                
                                <div align="center">
                                <span id="y44" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de X<sub>5</sub></label>
                                <select id="x5" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_i(this.value);
        javascript:clickLink15();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="0.1">0.1</option>
                                    <option value="0.2">0.2</option>
                                    <option value="0.3">0.3</option>
                                    <option value="0.4">0.4</option>
                                    <option value="0.5">0.5</option>
                                </select>
                                
                                <div align="center">
                                <span id="x55" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <div class="form-group">
                                <label for="exampleSelect1">Valor de Y<sub>5</sub></label>
                                <select id="y5" class="form-control" 
                                        onchange="
        actualizarGrafica();
        cond_j(this.value);
        javascript:clickLink16();
        javascript:GuardarNumeroClicksBD();">
                                    <option value="0">Seleccione su respuesta</option>
                                    <option value="1.090490">1.090490</option>
                                    <option value="1.030202">1.030202</option>
                                    <option value="1.106531">1.106531</option>
                                    <option value="1.266582">1.266582</option>
                                    <option value="1.268892">1.268892</option>
                                    <option value="1.325585">1.325585</option>
                                </select>
                                
                                <div align="center">
                                <span id="y55" style="display:none;" class="label label-danger">RESPUESTA INCORRECTA</span>
                            </div>
                                
                            </div>

                            <p align="right">

                                <a class="btn btn-primary" style="display:none;" id="siguiente" onclick="finalizar()" >
                                    Finalizar
                                </a>

                            </p>

                        </div>

                    </form> 

                </aside>
                <!-- SECCION PARA LA GRAFICA -->
                <!--col-xs-12 col-sm-8 col-md-9 col-lg-6-->

                <article class="col-md-9 mb-4">

                    <h2>Instrucciones</h2>
                    * 1.- Resuelve las preguntas a tu izquierda; una vez que lo hayas hecho aparecerá el escenario que contiene un ejercicio.
                    <p><p>
                        * 2.- Por cada respuesta verás la gráfica a tu derecha. 
                    <p><p>
                        * 3.- Calcula el valor de X y Y a dos decimales. 
                    <p>
                    <h3>Gráfica:</h3>
                    En esta sección puedes ir comparando tus resultados versus los valores originales.


                    <!-- INICIO GRÁFICA  -->
                    <script src="js/Chart.js"></script>

                    <div id="canvas-holder">
                        <canvas id="chart-area4" width="600" height="300"></canvas>
                    </div>

                    <section  id="tabla" style="display:none;">

                        <div class="panel panel-success">

                            <table class="table table-bordered">

                                <tr>
                                    <td class="success text-center">i</td>
                                    <td class="danger text-center">X<sub> i</sub></td>
                                    <td class="info text-center">Y<sub>ORIGINAL</sub></td>
                                    <td class="warning text-center">Y<sub> i</sub></td>
                                </tr>

                                <tr>
                                    <td class="success text-center">0</td>
                                    <td class="danger text-center">0</td>
                                    <td class="info text-center">1</td>
                                    <td class="warning text-center">0</td>
                                </tr>

                                <tr>
                                    <td class="success text-center">1</td>
                                    <td class="danger text-center"><div class="text-center" id="resultado6"></div></td>
                                    <td class="info text-center">1.004837</td>
                                    <td class="warning text-center"><div class="text-center" id="resultado1"></div></td>
                                </tr>

                                <tr>
                                    <td class="success text-center">2</td>
                                    <td class="danger text-center"><div class="text-center" id="resultado7"></div></td>
                                    <td class="info text-center">1.018731</td>
                                    <td class="warning text-center"><div class="text-center" id="resultado2"></div></td>
                                </tr>

                                <tr>
                                    <td class="success text-center">3</td>
                                    <td class="danger text-center"><div class="text-center" id="resultado8"></div></td>
                                    <td class="info text-center">1.040818</td>
                                    <td class="warning text-center"><div class="text-center" id="resultado3"></div></td>
                                </tr>

                                <tr>
                                    <td class="success text-center">4</td>
                                    <td class="danger text-center"><div class="text-center" id="resultado9"></div></td>
                                    <td class="info text-center">1.070320</td>
                                    <td class="warning text-center"><div class="text-center" id="resultado4"></div></td>
                                </tr>

                                <tr>
                                    <td class="success text-center">5</td>
                                    <td class="danger text-center"><div class="text-center" id="resultado10"></div></td>
                                    <td class="info text-center">1.106531</td>
                                    <td class="warning text-center"><div class="text-center" id="resultado5"></div></td>
                                </tr>

                            </table>

                        </div> 

                    </section> 

                </article>

            </div>

        </div>

        <footer class="footer">

            <div align="center" hidden="true" >
                <i>Fecha: <?php echo "<br>" . date("h:i:sa"); ?> </i>
            </div>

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

        <script language="javascript" type="text/javascript">
        
        //Frases para motivar 
            var frases = [
                "Para lograr tener éxito, tu deseo de éxito debe ser mayor que tu miedo al fracaso - Bill Cosby -",

                "La vida es como fotografía. Necesita los negativos para desarrollarse.",

                "Estoy agradecido por todos los que me dijeron NO. Es gracias a ellos estoy siendo yo mismo - Albert Einstein -",

                "El fracaso es un requisito para el éxito. Si quieres triunfar rápido, duplica el número de tus fracasos - Brian Tracy -",

                "Olvídate de todas las razones por las que no deberías hacerlo y piensa en la única razón por la que sí deberías hacerlo.",

                "Cuanto más entreno, más suerte tengo - Gary Player - ",

                "El éxito llega para todos aquellos que están ocupados buscándolo - Henry Thoreau - ",

                "El segundo es el primero de los perdedores - Ayrton Senna, ex-piloto de Fórmula 1 -",

                "Si crees que eres el mejor, ya no puedes mejorar. Si quieres ser el mejor, siempre debes hacerlo - Valentino Rossi, piloto de Moto GP -",

                "Detesté cada minuto de entrenamiento, pero me dije: No renuncies, sufre ahora y vive el resto de tu vida como un campeón - Muhammad Ali, ex boxeador estadounidense - ",

                "A veces el premio no es llegar o ganar, sino lo que aprendes durante el camino.",

                "Busca soluciones. Haz preguntas como “¿por qué no lo logré?”, “¿qué puedo hacer de forma diferente?”. Repetir lo mismo implica obtener lo mismo, ¡no lo olvides!",

                "Si se debió a falta de tiempo, preparación o dedicación, repite e insiste. A veces los objetivos requieren más esfuerzo del que pensábamos en un principio.",

                "Ten presente a esa persona que ha conseguido lo que tú te propones y piensa qué hubiera hecho ella.",

                "Crea tu ruta de cómo vas a hacer para conseguir tu reto. Y, en esa ruta, anota posibles problemas que puedas tener y lo que harás para prevenirlos o solucionarlos.",

                "Tu mente se predispone y tus acciones se enfocan a cumplir esa película que te narras. Si no te ves, no lo harás."
            ];

        // Funcion para cargar funciones de camara y consultas, y pausar modal
            function  cargarConsulta_Camara() {
                consultasFacial();
                activarCamara();
                pausarModal();
                sesionConsulta();
                
                consultaCada1Segundos();
                                
            }

        // Funcion analisis facial 
            function consultasFacial() {
        /// alert("consultasFacial");
                consultaCada5Segundos();
            }

        //Funcion activar la camara
            function activarCamara() {
<?php if ($activar_camara == "Activar") { ?>
                    miCamara = window.open('camara/index.php', '_blank');
<?php } ?>
        ///alert("actividad_camara");
            }

        // Funcion cerrrar la camara
            function  salir_camara() {
                <?php if ($activar_camara == "Activar") { ?>
                 miCamara.close();
<?php } ?>
            }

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
                            <?php if ($activar_camara == "Activar") { ?>
                 miCamara.close();
<?php } ?>
                            fechaFin();
        //href="cerrarsesion.php";
                            window.location = "cerrarsesion.php";
        //swal("Accion realizada!", "Que tengas un exelente dia.", "success");
                        });
            }

            function finalizar() {
                fechaFin();
                <?php if ($activar_camara == "Activar") { ?>
                 miCamara.close();
<?php } ?>
        //    window.location ="cerrarsesion.php";
                window.location = "nivel/index.php";
            }

            function correcto() {
                swal({
                    title: '¡ Muy bien !', 
                    text: '' + frases[Math.floor(Math.random() * 15)],
                    type: 'success',
                    confirmButtonText: '¡Sigamos adelante!',
                    confirmButtonColor: "#2ECCFA",
                    imageUrl: "images/mapache_correcto.png"
                });
            }

        ///inicio agregado para el boton ///
            function muestraEscenario() {
                if ($('#a').is(":disabled") &
                        $('#b').is(":disabled") &
                        $('#c').is(":disabled") &
                        $('#d').is(":disabled") &
                        $('#e').is(":disabled")) {
                    var elElemento = document.getElementById("ejemplo");
                    elElemento.style.display = 'block';
                    var Elemento = document.getElementById("tabla");
                    Elemento.style.display = 'block';
        //alert('Elemento visible');
                }
            }

            function muestraBotonSiguiente() {
                if (
                        $('#a').is(":disabled") &
                        $('#b').is(":disabled") &
                        $('#c').is(":disabled") &
                        $('#d').is(":disabled") &
                        $('#e').is(":disabled") &
                        $('#x1').is(":disabled") &
                        $('#x2').is(":disabled") &
                        $('#x3').is(":disabled") &
                        $('#x4').is(":disabled") &
                        $('#x5').is(":disabled") &
                        $('#y1').is(":disabled") &
                        $('#y2').is(":disabled") &
                        $('#y3').is(":disabled") &
                        $('#y4').is(":disabled") &
                        $('#y5').is(":disabled")
                        ) {
                    var elElemento = document.getElementById("siguiente");
                    elElemento.style.display = 'block';
        ///Mensaje para motivar al concluir el ejercicio
                    adelante();
        //alert('Elemento visible');
                } else {
        //alert('Elemento oculto');
                }
            }
        ///fin agrgado para el boton ///

        // Variables a guardar en base de datos
            var clics_Adivina; //cada vez que adivina
            var no_clics; //cada vez que da clocs
            var clics_Ayuda; //cada vez que busca la ayuda
            var clics_Ayuda_Video; //cada vez que busca la ayuda video

            var user = '<?php echo $username; ?>';
            var token = '<?php echo $token; ?>';

            var adivina = 0;
            var totalClicks = 0;
            var clicksAyuda = 0;
            var clicksVideo = 0;

        // Funcion consultar en base de datos los clics realizados en el ejercicio
            function sesionConsulta() {
        ////////////////////////////////////////////////////////////////////////////////
                $.ajax({
                    url: 'adivina.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {alumnos: user, token:token}
                }).done(function (resultado)
                {
                    adivina = resultado;
        // alert(adivina);
                    if (adivina === 0) {
                        clics_Adivina = 0;
                    } else {
                        clics_Adivina = adivina;
                    }
                });
        ////////////////////////////////////////////////////////////////////////////////
                $.ajax({
                    url: 'totalClicks.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {alumnos: user, token:token}
                }).done(function (resultado)
                {
                    totalClicks = resultado;
                    if (totalClicks === 0) {
                        no_clics = 0;
                    } else {
                        no_clics = totalClicks;
                    }
                });
        ////////////////////////////////////////////////////////////////////////////////
                $.ajax({
                    url: 'clicksAyuda.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {alumnos: user, token:token}
                }).done(function (resultado)
                {
                    clicksAyuda = resultado;
                    if (clicksAyuda === 0) {
                        clics_Ayuda = 0;
                    } else {
                        clics_Ayuda = clicksAyuda;
                    }
                });
        ////////////////////////////////////////////////////////////////////////////////
                $.ajax({
                    url: 'clicksVideo.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {alumnos: user, token:token}
                }).done(function (resultado)
                {
                    clicksVideo = resultado;
                    if (clicksVideo === 0) {
                        clics_Ayuda_Video = 0;
                    } else {
                        clics_Ayuda_Video = clicksVideo;
                    }
                });
        ////////////////////////////////////////////////////////////////////////////////
            }

            function GuardaVecesQueAdivino() {
                clics_Adivina++; //click de adivinanzas
        //var clicsAdivina = clics_Adivina;
                var user = '<?php echo $username; ?>';
                var actividad = 'Runge_Kutta2';
                $.ajax({
                    url: "registroAdivina.php",
                    type: 'POST',
                    dataType: 'html',
                    data: {clics: clics_Adivina, username: user, token:token, actividad: actividad}, success:
                            function (result) {}
                });
        //document.getElementById("valor1").innerHTML = clics_Adivina;
            }

            function GuardarNumeroClicksBD() {
                no_clics++;//click de adivinanzas
        //var no_clics = no_clics;
                var user = '<?php echo $username; ?>';
                var actividad = 'Runge_Kutta2';
                $.ajax({
                    url: "registro_clicks.php",
                    type: 'POST',
                    dataType: 'html',
                    data: {clics: no_clics, username: user, token:token, actividad: actividad}, success:
                            function (result) {}
                });
        //document.getElementById("valor2").innerHTML = no_clics;
            }

            function GuardaVecesQuePideAyuda() {
                clics_Ayuda++;
        //var no_clics_ayuda = clics_Ayuda;
                var user = '<?php echo $username; ?>';
                var actividad = 'Runge_Kutta2';
                $.ajax({
                    url: 'registroAyuda.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {clics: clics_Ayuda, username: user, token:token, actividad: actividad}, success:
                            function (result) {}
                });
        //document.getElementById("valor3").innerHTML = clics_Ayuda;
            }

            function GuardaVecesQuePideAyudaVideo() {
                clics_Ayuda_Video++;
        //var no_clics_ayuda = clics_Ayuda;
                var user = '<?php echo $username; ?>';
                var actividad = 'Runge_Kutta2';
                $.ajax({
                    url: 'registroAyudaVideo.php',
                    type: 'POST',
                    dataType: 'html',
                    data: {clics: clics_Ayuda_Video, username: user, token:token, actividad: actividad}, success:
                            function (result) {}
                });
        //document.getElementById("valor4").innerHTML = clics_Ayuda_Video;
            }

        ////Mensaje de haver concluido el ejercicio
            var tres = 0;
            function adelante() {
                tres++;
                if (tres <= 3) {
                    $("#myModalSiguiente").modal("show");
                    reproducirSiguiente();
                } else {
                }
            }

        //// variables para cada combo
            var i1 = 0;
            var i2 = 0;
            var i3 = 0;
            var i4 = 0;
            var i5 = 0;

            var i6 = 0;

            var i7 = 0;
            var i8 = 0;

            var i9 = 0;
            var i10 = 0;

            var i11 = 0;
            var i12 = 0;

            var i13 = 0;
            var i14 = 0;

            var i15 = 0;
            var i16 = 0;

        // mensajes de adivinanza
            function clickLink1() {

                i1++;

                if (i1 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i1 = 0;
                }
            }

            function clickLink2() {
                i2++;
                if (i2 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i2 = 0;
                }
            }

            function clickLink3() {
                i3++;
                if (i3 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i3 = 0;
                }
            }

            function clickLink4() {
                i4++;
                if (i4 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i4 = 0;
                }
            }


            function clickLink5() {
                i5++;
                if (i5 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i5 = 0;
                }
            }

            function clickLink6() {
                i6++;
                if (i6 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i6 = 0;
                }
            }

            function clickLink7() {
                i7++;
                if (i7 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i7 = 0;
                }
            }

            function clickLink8() {
                i8++;
                if (i8 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i8 = 0;
                }
            }

            function clickLink9() {
                i9++;
                if (i9 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i9 = 0;
                }
            }

            function clickLink10() {
                i10++;
                if (i10 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i10 = 0;
                }
            }

            function clickLink11() {
                i11++;
                if (i11 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i11 = 0;
                }
            }

            function clickLink12() {
                i12++;
                if (i12 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i12 = 0;
                }
            }

            function clickLink13() {
                i13++;
                if (i13 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i13 = 0;
                }
            }

            function clickLink14() {
                i14++;
                if (i14 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i14 = 0;
                }
            }

            function clickLink15() {
                i15++;
                if (i15 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i15 = 0;
                }
            }

            function clickLink16() {
                i16++;
                if (i16 === 3) {
                    $("#myModalEnojado").modal("show");
                    reproducirEnojado();

                    GuardaVecesQueAdivino();
                    i16 = 0;
                }
            }

        // Bloqueando respuestas correctas
            function cond_1() {
                frm = document.form1;
                respuesta = frm.a.selectedIndex;
                var elElemento = document.getElementById("a1");
                switch (respuesta) {
                    case 4:
                        $('#a').prop('disabled', true);
                        $('#a').addClass('btn btn-info');
                        elElemento.style.display = 'none';
                        correcto();
                        return true;
                        break;
                }
                if (respuesta !=4){                    
                    elElemento.style.display = 'block';
                } 
            }

            function cond_2() {
                frm = document.form1;
                respuesta = frm.b.selectedIndex;
                var elElemento = document.getElementById("b1");
                switch (respuesta) {
                    case 2:
                        $('#b').prop('disabled', true);
                        $('#b').addClass('btn btn-info');
                        elElemento.style.display = 'none';
                        correcto();
                        break;
                }
                if (respuesta !=2){                    
                    elElemento.style.display = 'block';
                } 
            }

            function cond_3() {
                frm = document.form1;
                respuesta = frm.c.selectedIndex;
                var elElemento = document.getElementById("c1");
                switch (respuesta) {
                    case 2:
                        $('#c').prop('disabled', true);
                        $('#c').addClass('btn btn-info');
                        elElemento.style.display = 'none';
                        correcto();
                        break;
                }
                if (respuesta !=2){                    
                    elElemento.style.display = 'block';
                } 
            }

            function cond_4() {
                frm = document.form1;
                respuesta = frm.d.selectedIndex;
                var elElemento = document.getElementById("d1");
                switch (respuesta) {
                    case 3:
                        $('#d').prop('disabled', true);
                        $('#d').addClass('btn btn-info');
                        elElemento.style.display = 'none';
                        correcto();
                        break;
                }
                if (respuesta !=3){                    
                    elElemento.style.display = 'block';
                } 
            }

            function cond_5() {
                frm = document.form1;
                respuesta = frm.e.selectedIndex;
                var elElemento = document.getElementById("e1");
                switch (respuesta) {
                    case 3:
                        $('#e').prop('disabled', true);
                        $('#e').addClass('btn btn-info');
                        elElemento.style.display = 'none';
                        correcto();
                        break;
                }
                if (respuesta !=3){                    
                    elElemento.style.display = 'block';
                } 
            }

            function cond_6() {
                frm = document.form1;
                respuesta = frm.f.selectedIndex;
                var elElemento = document.getElementById("f1");
                switch (respuesta) {
                    case 2:
                        $('#f').prop('disabled', true);
                        $('#f').addClass('btn btn-info');
                        elElemento.style.display = 'none';
                        correcto();
                        break;
                }
                if (respuesta !=2){                    
                    elElemento.style.display = 'block';
                } 
            }

            function cond_a() {
                var elElemento = document.getElementById("x11");
                if ($('#x1').val() == 0.1) {
                    $('#x1').prop('disabled', true);
                    $('#x1').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_b() {
                var elElemento = document.getElementById("y11");
                if ($('#y1').val() == 1.004837) {
                    $('#y1').prop('disabled', true);
                    $('#y1').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_c() {
                var elElemento = document.getElementById("x22");
                if ($('#x2').val() == 0.2) {
                    $('#x2').prop('disabled', true);
                    $('#x2').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_d() {
                var elElemento = document.getElementById("y22");
                if ($('#y2').val() == 1.018731) {
                    $('#y2').prop('disabled', true);
                    $('#y2').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_e() {
                var elElemento = document.getElementById("x33");
                if ($('#x3').val() == 0.3) {
                    $('#x3').prop('disabled', true);
                    $('#x3').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_f() {
                var elElemento = document.getElementById("y33");
                if ($('#y3').val() == 1.040818) {
                    $('#y3').prop('disabled', true);
                    $('#y3').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_g() {
                var elElemento = document.getElementById("x44");
                if ($('#x4').val() == 0.4) {
                    $('#x4').prop('disabled', true);
                    $('#x4').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_h() {
                var elElemento = document.getElementById("y44");
                if ($('#y4').val() == 1.070320) {
                    $('#y4').prop('disabled', true);
                    $('#y4').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_i() {
                var elElemento = document.getElementById("x55");
                if ($('#x5').val() == 0.5) {
                    $('#x5').prop('disabled', true);
                    $('#x5').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

            function cond_j() {
                var elElemento = document.getElementById("y55");
                if ($('#y5').val() == 1.106531) {
                    $('#y5').prop('disabled', true);
                    $('#y5').addClass('btn btn-info');
                    elElemento.style.display = 'none';
                    //correcto();
                }else{
                   elElemento.style.display = 'block'; 
                }
            }

        // variables para la consulta de cada 20 segundos
            var user = '<?php echo $username; ?>';
            var cronometro;

            var totalEmociones = 0;
            var totalInicio;
            var aumento = 1;

            // Funcion de consulta facial y estodo de frustración
            function consultaCada5Segundos() {
                // varible para segundos 
                contador_s = 0;
                // Funcion cronometro
                cronometro = setInterval(function () {

                    if (contador_s === 5) {
                        contador_s = 0;

                        $.ajax({
                            url: 'consulta.php',
                            type: 'POST',
                            dataType: 'html',
                            data: {alumnos: user, token:token}
                        }).done(function (resultado)
                        {
                            // alert(resultado);
                            var a = resultado;
                            var emocion = "";
                            for (i = 0; i < a.length; i++) {
                                if (a.charAt(i) === "A" || a.charAt(i) === "U" || a.charAt(i) === "1" || a.charAt(i) === "2" || a.charAt(i) === "3" || a.charAt(i) === "4" || a.charAt(i) === "5" || a.charAt(i) === "6" || a.charAt(i) === "7" || a.charAt(i) === "8" || a.charAt(i) === "9" || a.charAt(i) === "0" || a.charAt(i) === "-")
                                    emocion = emocion.concat(a.charAt(i));
                            }
                            // alert(emocion);
                            if (emocion === "AU1-AU12" || emocion === "AU2-AU12" || emocion === "AU4-AU25" || emocion === "AU4-AU26") {
                                $.ajax({
                                    url: 'analisis_conteo.php',
                                    type: 'POST',
                                    dataType: 'html',
                                    data: {alumnos: user, token:token}
                                }).done(function (resultado)
                                {
                                    // alert(resultado);
                                    totalEmociones = resultado;
                                    if (aumento === 1) {
                                        totalInicio = 5;
                                    } else {
                                    }
                                    if (totalEmociones >= totalInicio) {
                                        aumento++;
                                        var suma;
                                        suma = totalInicio + 5;
                                        totalInicio = suma;
                                        // alert(totalInicio);
                                        $("#myModalFrustacion").modal("show");
                                        reproducirFrustrado();
                                    } else {
                                        // alert(totalEmociones);
                                        // alert(totalInicio);
                                    }
                                });
                            }
                        });
                    }
                    contador_s++;
                }, 1000);
            }
            ;

        // Funcion actualizar grafica
            function actualizarGrafica() {
                var y1 = document.forms["form1"].elements[7].value;
                var y2 = document.forms["form1"].elements[9].value;
                var y3 = document.forms["form1"].elements[11].value;
                var y4 = document.forms["form1"].elements[13].value;
                var y5 = document.forms["form1"].elements[15].value;

                document.getElementById("resultado1").innerHTML = "y1: " + y1;
                document.getElementById("resultado2").innerHTML = "y2: " + y2;
                document.getElementById("resultado3").innerHTML = "y3: " + y3;
                document.getElementById("resultado4").innerHTML = "y4: " + y4;
                document.getElementById("resultado5").innerHTML = "y5: " + y5;

                var x1 = document.forms["form1"].elements[6].value;
                var x2 = document.forms["form1"].elements[8].value;
                var x3 = document.forms["form1"].elements[10].value;
                var x4 = document.forms["form1"].elements[12].value;
                var x5 = document.forms["form1"].elements[14].value;

                document.getElementById("resultado6").innerHTML = "x1: " + x1;
                document.getElementById("resultado7").innerHTML = "x2: " + x2;
                document.getElementById("resultado8").innerHTML = "x3: " + x3;
                document.getElementById("resultado9").innerHTML = "x4: " + x4;
                document.getElementById("resultado10").innerHTML = "x5: " + x5;

                var lineChartData = {
        //labels : ["0","0.5","1","1.5","2"],
                    labels: [parseFloat("0"), parseFloat(x1), parseFloat(x2), parseFloat(x3), parseFloat(x4), parseFloat(x5)],
                    datasets: [
                        {
                            label: "Valores reales",
                            fillColor: "rgba(220,220,220,0.2)",
                            strokeColor: "#6b9dfa",
                            pointColor: "#1e45d7",
                            pointStrokeColor: "#fff",
                            pointHighlightFill: "#fff",
                            pointHighlightStroke: "rgba(220,220,220,1)",
                            data: [1, 1.004837, 1.018731, 1.040818, 1.070320, 1.106531]},
                        {
                            label: "Runge_Kutta2",
                            fillColor: "rgba(151,187,205,0.2)",
                            strokeColor: "#e9e225",
                            pointColor: "#faab12",
                            pointStrokeColor: "#fff",
                            pointHighlightFill: "#fff",
                            pointHighlightStroke: "rgba(151,187,205,1)",
                            data: [parseFloat("1"), parseFloat(y1), parseFloat(y2), parseFloat(y3), parseFloat(y4), parseFloat(y5)]
        //data : [4,parseFloat(x2),5.559,5.952,6.257]
                        }]};
                var ctx4 = document.getElementById("chart-area4").getContext("2d");
                window.myPie = new Chart(ctx4).Line(lineChartData, {responsive: true});
            }
        //fin de la función

        // Funcion insertar fecha al salir
            function fechaFin() {
                $.ajax({url: "registroFin.php",
                    cache: false, type: "POST",
                    data: {username: user, token:token}, success:
                            function (result) {}});
            }
            
                        // Funcion siguiente ejercicio
function siguienteEjercicio() {

fechaFin();
<?php if ($activar_camara == "Activar") { ?>
                 miCamara.close();
<?php } ?>
//    window.location ="cerrarsesion.php";
window.location = "nivel/index.php";

}

//            funcion de consulta cada 1 s
        function consultaCada1Segundos() {

    //                iniciamos una variable de 0 para los segundos
            contador_s1 = 0;
    //                inciar el setInterval para el contador 
            cronometro1 = setInterval(function () {
    //                    condicionamos que al ser 5 el contador regrese a ser cero
                if (contador_s1 === 1) {
                    contador_s1 = 0;
    //                        al cumplir los 1 segundos que haga la consulta con ajax 
                   
                   //inicion de funcion esenario y botón //
                        muestraEscenario();
                        muestraBotonSiguiente();
                        //fin de funcion esenario y botón //

                }

    //                    aumentar el contador 
                contador_s1++;
            }, 1000);

        }
        ;

        </script>

    </body> 

</html>