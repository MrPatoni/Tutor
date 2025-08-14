
<div class="container text-center">

    <div id="myModalModal" class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">


                <!-- Carousel -->
                <div id="homeCarousel" class="carousel slide" data-ride="carousel">

                    <!-- Wrapper for slides -->
                    <div class="carousel-inner">

                        <div class="item active">
                            <img class="img-responsive" src="img2/diapositiva16.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--One Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva17.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva18.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva19.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--One Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva20.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva21.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva22.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--One Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva23.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva24.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva25.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--One Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva26.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                        <div class="item">
                            <img class="img-responsive" src="img2/diapositiva27.jpg" alt="...">
                            <div class="carousel-caption">
                                <!--Another Image-->
                            </div>
                        </div>

                    </div>

                    <!-- Controls -->
                    <a class="left carousel-control" href="#homeCarousel" role="button" data-slide="prev">
                        <span class="glyphicon glyphicon-chevron-left"></span>
                    </a>
                    <a class="right carousel-control" href="#homeCarousel" role="button" data-slide="next">
                        <span class="glyphicon glyphicon-chevron-right"></span>
                    </a>
                </div>
                <!-- Carousel -->

            </div>
        </div>
    </div>
</div>

<script>

    $(function () {

        $(document).ready(function () {

            //$("#myModal").modal("show");


            $("#myBtn").click(function () {
                $("#myModalModal").modal("hide");
            });

            $("#myModalModal").on('hidden.bs.modal', function () {
                pausarModal();
                //  alert("Esta accion se ejecuta al cerrar el modal")

            });

        });

        window.reproducirModal = function () {
            // document.getElementById("homeCarousel").play();
            $('#homeCarousel').carousel('cycle');
        };

        window.pausarModal = function () {
            //document.getElementById("homeCarousel").pause(); 
            $('#homeCarousel').carousel('pause');
        };

        $('#homeCarousel').carousel({
            interval: 3000,
            pause: "false"
        });

        $('#playButton').click(function () {
            $('#homeCarousel').carousel('cycle');
        });

        $('#pauseButton').click(function () {
            $('#homeCarousel').carousel('pause');
        });

    });
</script>