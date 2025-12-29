    <link rel="stylesheet" href="<?php echo URL?>public/css/pie.css">
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <br>
    <div class="container-fluid">
    	<div class="container">
    		<div class="clearfix">&nbsp;</div>
    		<div class="row">
    			<div class="col-6 col-md-3">
    				<h2 class="pie">Informaci&oacute;n</h2>
    				<span class="divisiones">
    					<p><a href="<?php echo URL?>DefaultController/nosotros/" class="pie">Acerca de nosotros</a></p>
    					<p><a href="<?php echo URL?>DefaultController/servicios/" class="pie">Servicio al cliente</a></p>
    					<p><a href="<?php echo URL?>DefaultController/dispositivos/" class="pie">B&uacute;squeda avanzada</a></p>
    					<p><a href="<?php echo URL?>DefaultController/contacto/" class="pie">Cont&aacute;ctanos</a></p>
    				</span>
    			</div>
    			<div class="col-6 col-md-3">
    				<h2 class="pie">¿Por qu&eacute; comprarnos?</h2>
    				<span class="divisiones">
    					<p><a href="<?php echo URL?>DefaultController/servicios/" class="pie">Trayectoria</a></p>
    					<p><a href="<?php echo URL?>DefaultController/politica/" class="pie">Pol&iacute;tica de privacidad</a></p>
<!--    					<p><a href="#" class="pie">B&uacute;squeda de t&eacute;rminos</a></p>-->
    				</span>
    			</div>
    			<div class="col-6 col-md-3">
    				<h2 class="pie">Mi cuenta</h2>
    				<span class="divisiones">
<!--
    					<p><a href="#" class="pie">Registrarse</a></p>
-->
    					<p><a href="<?php echo URL?>UsuarioController/index/" class="pie">Iniciar sesi&oacute;n</a></p>
    					<p><a href="<?php echo URL?>ProductoController/carrito/" class="pie" class="pie">Ver el carrito</a></p>
<!--    					<p><a href="#" class="pie">Ayuda</a></p>   -->
    				</span>
    			</div>
    			<div class="col-6 col-md-3">
    				<div class="container">
	    				<div class="row">
	    					<div class="col-12">
	    						<h2 class="pie">Contacto</h2>
	    						<span>
			    					<p class="contacto">+593 98 679 0471</p>
			    					<p class="contacto">+593 98 739 0117</p>
			    					<p class="contacto">+593 99 149 2704</p>
			    				</span>
	    					</div>
	    					<div class="col-12">
	    						<h2 class="pie">S&iacute;guenos</h2>
    							<div class="container">
                                    <div class="row">
                                        <div class="col-2 d-none d-lg-block">
                                            &nbsp;
                                        </div>
                                        <div class="col">
                                            <a href="https://www.facebook.com/mecsistel" target="_blank" class="fa fa-facebook" style="color:rgb(0, 102, 173);"></a> 
                                            <a href="https://twitter.com/mecsistel_ec" target="_blank" class="fa fa-twitter" style="color:rgb(0, 102, 173);"></a>
                                            <a href="https://www.instagram.com/mecsistel/" target="_blank" class="fa fa-instagram" style="color:rgb(0, 102, 173);"></a> 
                                            <a href="https://www.youtube.com/channel/UC1vrsDZH5GzBVNe38VC3zbQ" target="_blank" class="fa fa-youtube" style="color:rgb(0, 102, 173);"></a>
                                            <a href="https://api.whatsapp.com/send?phone=593986790471&text=%C2%A1Hola!%20Necesito%20tu%20ayuda." target="_blank" class="fa fa-whatsapp" style="color:rgb(0, 102, 173);"></a>
                                        </div>
                                    </div>  
								</span>
	    					</div>
	    				</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </div>
    <hr>
    <div class="container">
        <div class="row">
            <div class="col text-center">
                <b>MECSISTEL 2022. DERECHOS RESERVADOS.</b>
            </div>
        </div>        
        <div class="clearfix">&nbsp;</div>
    </div>
	<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
    <script 
		src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" 
		integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" 
		crossorigin="anonymous"
	></script>
    <script 
		src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" 
		integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" 
		crossorigin="anonymous"
	></script>
    <script type="text/javascript">
        if (parseInt(localStorage.getItem("contadorCarrito"))>=2)
        {
            localStorage.setItem("contadorCarrito", 0);
        }
    </script>
  </body>
</html>