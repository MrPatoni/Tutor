<!DOCTYPE html>
<html lang="en">
    <head>
        <title></title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <script>
      //$(window).load(function(){
      //      $('#myModal').modal('show');
      //});

            $(function () {
                $('#modal').modal('toggle');
            });


      //////////////////

            $(document).ready(function () {

                //$("#myModal").modal("show");


                $("#myBtn").click(function () {
                    $("#myModalSiguiente").modal("hide");
                });

                $("#myModalSiguiente").on('hidden.bs.modal', function () {
                    pausarSiguiente();
                    //  alert("Esta accion se ejecuta al cerrar el modal")  
                });

            });

      /////////////


            window.reproducirSiguiente = function () {
                document.getElementById("videoSiguiente").play();
            };

            window.pausarSiguiente = function () {
                document.getElementById("videoSiguiente").pause();
            };


        </script>
    </head>
    <body>

        <div align="center" class="container">

            <!--<h2>Modal Example</h2>-->
            <!-- Trigger the modal with a button -->
            <!--<button type="button" onclick="reproducir()" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">Open Modal</button>-->

            <!-- Modal -->
            <div align="center" class="modal fade" id="myModalSiguiente" role="dialog">
                <div align="center" class="modal-dialog modal-lg">

                    <!-- Modal content-->
                    <div align="center" class="modal-content">

                        <!--        <div align="center" class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span align="center" aria-hidden="true">&times;</span>
                                        </button>
                                </div>-->

                        <div align="center" class="modal-body"    >
                          <!--<p>Some text in the modal.</p>-->
                            <div class="embed-responsive embed-responsive-16by9"> 


                                <video align="center" align="center" id="videoSiguiente" >

                                    <source src="videos_login/siguiente.mp4" type="video/mp4">

<!--<source src="videos_login/MapacheParlanteV1.mp4" type="video/mp4">-->
                                </video>

                            </div> 

                        </div>

                                <div align="center" class="modal-footer">
                                    <!--<button align="center"  type="button" class="btn btn-danger" data-dismiss="modal" >Cerrar</button>-->
                                    
                                    <p align="center">
                                <a class="btn btn-primary" id="siguienteEjercicio" onclick="siguienteEjercicio()">
                                    Siguiente ejercicio
                                </a>
                            </p>
                            
                                </div>
                        
                    </div>

                </div>
            </div>

        </div>

    </body>
    
</html>