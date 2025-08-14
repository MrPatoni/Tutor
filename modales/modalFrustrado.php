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
                    $("#myModalFrustacion").modal("hide");
                });

                $("#myModalFrustacion").on('hidden.bs.modal', function () {
                    pausarFrustrado();
                    //  alert("Esta accion se ejecuta al cerrar el modal")  
                });

            });

      /////////////


            window.reproducirFrustrado = function () {
                document.getElementById("videoFrustrado").play();
            };

            window.pausarFrustrado = function () {
                document.getElementById("videoFrustrado").pause();
            };


        </script>
    </head>
    <body>

        <div align="center" class="container">

            <!--<h2>Modal Example</h2>-->
            <!-- Trigger the modal with a button -->
            <!--<button type="button" onclick="reproducir()" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">Open Modal</button>-->

            <!-- Modal -->
            <div align="center" class="modal fade" id="myModalFrustacion" role="dialog">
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


                                <video align="center" align="center" id="videoFrustrado" >

                                    <source src="videos_login/mapache_ayuda.mp4" type="video/mp4">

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