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
                    $("#myModalBien").modal("hide");
                });

                $("#myModalBien").on('hidden.bs.modal', function () {
                    pausarFrustrado();
                    //  alert("Esta accion se ejecuta al cerrar el modal")  
                });

            });

      /////////////


            window.reproducirBien = function () {
                document.getElementById("videoBien").play();
            };

            window.pausarBien = function () {
                document.getElementById("videoBien").pause();
            };


        </script>
    </head>
    <body>

        <div align="center" class="container">

            <!--<h2>Modal Example</h2>-->
            <!-- Trigger the modal with a button -->
            <!--<button type="button" onclick="reproducir()" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">Open Modal</button>-->

            <!-- Modal -->
            <div align="center" class="modal fade" id="myModalBien" role="dialog">
                <div align="center" class="modal-dialog modal-lg">

                    <!-- Modal content-->
                    <div align="center" class="modal-content">

                        <div align="center" class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <!--<span align="center" aria-hidden="true">Creo que estás teniendo problemas con los ejercicios &times;</span>-->
                                <span align="center" aria-hidden="true">&times;</span>
                            </button>
                            <!--<h4 align="center" class="modal-title" >Metodo de Euler</h4>-->
                        </div>

                        <div align="center" class="modal-body"    >
                          <!--<p>Some text in the modal.</p>-->
                            <div class="embed-responsive embed-responsive-16by9"> 


                                <video align="center" align="center" id="videoBien" >


                                    <source src="videos_login/mapache_muybien.mp4" type="video/mp4">

<!--<source src="videos_login/MapacheParlanteV1.mp4" type="video/mp4">-->
                                </video>

                            </div> 

                        </div>

                        <!--        <div align="center" class="modal-footer">
                                    <button align="center"  type="button" class="btn btn-danger" data-dismiss="modal" >Cerrar</button>
                                </div>
                        -->
                    </div>

                </div>
            </div>

        </div>

    </body>
    
</html>
