<link rel="stylesheet" type="text/css" href="<?php echo URL?>public/css/dispositivos.css">
<script type="text/javascript" src="<?php echo URL?>public/js/dispositivos.js"></script>
<form action="carrito.php" method="POST" name="enviar">
<input type="hidden" name="caja_valor" id="caja_valor" value="">
<input type="hidden" name="nombre_valor" id="nombre_valor" value="">
<input type="hidden" name="apellido_valor" id="apellido_valor" value="">
<input type="hidden" name="celular_valor" id="celular_valor" value="">
<input type="hidden" name="correo_valor" id="correo_valor" value="">
</form>
<script type="text/javascript">
	if (parseInt(localStorage.getItem("totalProductos"))==0 || localStorage.getItem("totalProductos")==null) 
	{
		url='<?php echo URL; ?>';
		location.replace(url+'ProductoController/carritocero/');
	}
	if (parseInt(localStorage.getItem("contadorCarrito"))<2)
	{
		let valor = localStorage.getItem("matrizProductos");
		let nombreCaja=localStorage.getItem("nombre");
		let apellidoCaja=localStorage.getItem("apellido");
		let celularCaja=localStorage.getItem("celular");
		let correoCaja=localStorage.getItem("correo");
		document.getElementById("caja_valor").value = valor;
		document.getElementById("nombre_valor").value = nombreCaja;
		document.getElementById("apellido_valor").value = apellidoCaja;
		document.getElementById("celular_valor").value = celularCaja;
		document.getElementById("correo_valor").value = correoCaja;
		document.enviar.submit();
	}
</script>

<?php
	$matrizCompras=array();
	$vectorCodigos="";
	$vectorCantidades="";
	$texto="";
	if (!isset($_POST["caja_valor"]))
	{
		echo("<meta http-equiv='refresh' content='1'>");
		$compraMatriz = "";
		$nombre = "";
		$apellido = "";
		$celular = "";
		$correo = "";
	}
	else
	{
		$compraMatriz = $_POST["caja_valor"];
		$nombre = $_POST["nombre_valor"];
		$apellido = $_POST["apellido_valor"];
		$celular = $_POST["celular_valor"];
		$correo = $_POST["correo_valor"];
		$vectorCompras=explode(";", $compraMatriz);
		unset($vectorCompras[sizeof($vectorCompras)-1]);
		foreach ($vectorCompras as $compra) 
		{
			$elemento=explode(",", $compra);
			array_push($matrizCompras,$elemento);
		}
		for ($i=0; $i < sizeof($matrizCompras); $i++) 
		{
			$texto.=strval($matrizCompras[$i][1]).'('.strval($matrizCompras[$i][4]).')%20|%20';
			$vectorCodigos.=strval($matrizCompras[$i][1]).',';
			$vectorCantidades.=strval($matrizCompras[$i][4]).',';
		}
	}
?>
<div class="container">
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col" align="center">
			<h4>Tu carrito de compras</h4>
		</div>
	</div>
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col text-center">
			<div class="table-responsive">
				<table class="table blanco">
				  <thead>
				    <tr>
				      <th scope="col">Imagen</th>
				      <th scope="col">Código</th>
				      <th scope="col">Nombre</th>
				      <th scope="col">Precio</th>
				      <th scope="col">Cantidad</th>
				      <th scope="col">Subtotal</th>
				    </tr>
				  </thead>
				  <tbody>
				  	<?php
				  		for ($i=0; $i < sizeof($matrizCompras); $i++) 
				  		{ 
				  			echo '<tr>';
				  			for ($j=0; $j < 6; $j++) 
				  			{ 
				  				if ($j==0) 
				  				{
				  					echo '  <td class="align-middle"><img src="'.URL.'public/img/productos/'.$matrizCompras[$i][$j].'" class="img-fluid" alt="Responsive image" width="100px"></td>';
				  				}
				  				else
				  				{
							    	echo '  <td class="align-middle">'.$matrizCompras[$i][$j].'</td>';
								}
				  			}
				  			echo '</tr>';
						}
				    ?>
				    <tr>
				    	<td colspan="4" class="text-left">
				    		*Precios no incluyen IVA
				    	</td>
				    	<td class="text-right">
				    		<b>Total:</b>
				    	</td>
				    	<td>
				    		<script type="text/javascript">document.write(localStorage.getItem("totalProductos"));</script>
				    	</td>
				    </tr>
				  </tbody>
				</table>
			</div>
		</div>
	</div>
</div>
<div class="container">
	<div class="row">
		<div class="col text-left">
			<h5>Llene el formulario para registrar su pedido o pulse el botón para contactarse directamente por WhatsApp.</h5>
		</div>
		<div class="col-3 text-center">
			<a href="https://api.whatsapp.com/send?phone=593986790471&text=<?php echo $texto; ?>" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
				<i class="fa fa-whatsapp" style="color: white;"></i> Realizar pedido
			</a>
		</div>
	</div>
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col">
			<form class="row g-3 needs-validation" action="validado" onsubmit="realizarRegistro(nombre.value,apellido.value,celular.value,correo.value);" method="POST" novalidate>
			  <div class="col-md-4">
			    <label for="nombre" class="form-label">Nombre</label>
			    <input type="text" name="nombre" class="form-control" value="<?php echo $nombre; ?>" id="nombre" required>
			    <div class="invalid-feedback">
			      Ingrese un nombre v&aacute;lido.
			    </div>
			  </div>
			  <div class="col-md-4">
			    <label for="apellido" class="form-label">Apellido</label>
			    <input type="text" name="apellido" class="form-control" id="apellido" value="<?php echo $apellido; ?>" required>
			    <div class="invalid-feedback">
			      Ingrese un apellido v&aacute;lido.
			    </div>
			  </div>
			  <div class="col-md-4">
			    <label for="celular" class="form-label">N&uacute;mero de celular</label>
			    <div class="input-group has-validation">
			      <span class="input-group-text" id="inputGroupPrepend">+593</span>
			      <input type="text" name="celular" class="form-control" id="celular" value="<?php echo $celular; ?>" aria-describedby="inputGroupPrepend" required>
			      <div class="invalid-feedback">
			        Ingrese un n&uacute;mero de celular v&aacute;lido.
			      </div>
			    </div>
			  </div>
			  <div class="col">
			    <label for="correo" class="form-label">Correo electrónico</label>
			    <input type="text" name="correo" class="form-control" id="correo" value="<?php echo $correo; ?>" required>
			    <div class="invalid-feedback">
			      Ingrese un correo electr&oacute;nico v&aacute;lido.
			    </div>
			  </div>
			  <div class="col-12">&nbsp;</div>
			  <div class="col-12">
			    <button class="btn btn-primary" type="submit">Registrar pedido</button>
			  </div>
			  <input type="hidden" name="codigos" id="codigos" value="<?php echo $vectorCodigos?>">
			  <input type="hidden" name="cantidades" id="codigos" value="<?php echo $vectorCantidades?>">
			</form>
			<script type="text/javascript">
				(function () 
				{
				  'use strict'
				  var forms = document.querySelectorAll('.needs-validation')
				 Array.prototype.slice.call(forms).forEach(function (form) 
				 {
				      form.addEventListener('submit', function (event) 
				      {
				        if (!form.checkValidity()) 
				        {
				          event.preventDefault()
				          event.stopPropagation()
				        }
				        form.classList.add('was-validated')
				      }, false)
				    })
				})()
			</script>
		</div>
	</div>
</div>