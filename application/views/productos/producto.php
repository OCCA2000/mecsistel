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
			<div class="container">
				<div class="row">
					<div class="col text-center">
						<h5>Búsqueda</h5>
					</div>
				</div>
				<div class="row">
					<div class="col">
						<form  name="FrmPagina" action="javascript:;" onsubmit="redirigirBuscar(TxtBusqueda.value,CmbTipo.value,CmbSubtipo.value,'<?php echo URL ?>');" method="post">
						  <div class="form-group row">
						    <label for="tipo" class="col-sm-2 col-form-label"><h5>Tipo</h5></label>
						    <div class="col-sm-10">
						      	<select name="CmbTipo" class="form-control" id="CmbTipoBusqueda" onchange="redirigirTipo(this.value,'<?php echo URL ?>');">
								  <?php 
								  	if($bandera==1)
								  		$this->seleccionarTipo($tipo);
								  	else
								  		$productos->seleccionarTipo($tipo);
								  ?>
								</select>
						    </div>
						  </div>
						  <div class="form-group row">
						    <label for="subtipo" class="col-sm-2 col-form-label"><h5>Subtipo</h5></label>
						    <div class="col-sm-10">
						      	<select name="CmbSubtipo" class="form-control" id="CmbTipoBusqueda" onchange="redirigirSubtipo(CmbTipo.value,this.value,'<?php echo URL ?>');">
								  <?php 
								  	if($bandera==1)
								  		$this->seleccionarSubtipo($tipo+1,$subtipo);
								  	else
								  		$productos->seleccionarSubtipo($tipo+1,$subtipo);
								  ?>
								</select>
						    </div>
						  </div>
						  <div class="form-group row">
						    <label for="producto" class="col-sm-2 col-form-label"><h5>Producto</h5></label>
						    <div class="col-sm-10">
						      	<input name="TxtBusqueda" class="form-control" type="text" placeholder="" aria-label="default input example" value="<?php
						      		if ($texto!='default')
						      		{
						      			$texto=str_replace('_', ' ', $texto);
						      			echo $texto;
						      		}
						      	?>">
						    </div>
						  </div>
						  <div class="form-group row">
						  	<div class="col-5"></div>
						    <div class="col-2">
						      	<input type="button" class="btn btn-primary" onclick="redirigirBuscar(TxtBusqueda.value,CmbTipo.value,CmbSubtipo.value,'<?php echo URL ?>');" value="Buscar" name="boton"/> 
						    </div>
						    <div class="col-5"></div>
						  </div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>
	<?php 
	  if($bandera==1)
	    $this->tablaResultados($tipo,$subtipo,$texto);
	  else
	  	$productos->tablaResultados($tipo,$subtipo,$texto,$indiceInicial,$indiceFinal);
	?>
</div>