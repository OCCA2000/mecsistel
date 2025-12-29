<link rel="stylesheet" type="text/css" href="<?php echo URL?>public/css/dispositivos.css">
<script type="text/javascript" src="<?php echo URL?>public/js/dispositivos.js"></script>
<div class="container">
	<div class="clearfix">&nbsp;</div>
	<div class="row azul" style="height:50px;" align="center">
		<div class="col">
			<a href="<?php echo URL?>ProductoController/carrito/" class="carrito">Tus compras</a>
		</div>
		<div class="col">
			<a href="<?php echo URL?>ProductoController/carrito/">
			<img src="<?php echo URL?>public/img/carrito.gif" class="img-fluid" alt="Responsive image" width="50px">
			</a>
		</div>
		<div class="col" align="left">
			<span class="carrito">Total: $ <script type="text/javascript">document.write(localStorage.getItem("totalProductos"));</script></span>
		</div>
	</div>
</div>
<div class="container">
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col">
			<?php 
				$productoFinal=$this->obtenerDispositivo($indice);
			?>
	        <div class="col-12 d-block d-sm-none">&nbsp;</div>
	        <div class="col-12 col-sm-4">
	        <input type="button" class="btn btn-primary" onclick="insertarCarrito('<?php echo URL;?>','<?php echo $productoFinal->getPro_imagen()?>','<?php echo $productoFinal->getPro_codigo()?>','<?php echo $productoFinal->getPro_nombre()?>','<?php echo $productoFinal->getPro_precio()?>',TxtCantidad.value);" value="A&ntilde;adir al carrito" name="boton"/>
	        </div>
	        </form>
	        </div>
	        </div>
		</div>
	</div>
	<div class="clearfix">&nbsp;</div>
	<?php
		if($productoFinal->getPro_caracteristicas()!=Null)
		{
			echo '<div class="row">';
			echo '	<div class="col">';
			echo '		<h5>Características</h5>';
			echo $productoFinal->getPro_caracteristicas();
			echo '	</div>';
			echo '</div>';
		}
		if($productoFinal->getPro_especificaciones()!=Null)
		{
			echo '<div class="row">';
			echo '	<div class="col">';
			echo '		<h5>Especificaciones</h5>';
			echo $productoFinal->getPro_especificaciones();
			echo '	</div>';
			echo '</div>';
		}
	?>
</div>