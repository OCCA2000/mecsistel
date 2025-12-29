<link rel="stylesheet" type="text/css" href="<?php echo URL?>public/css/contacto.css">
<?php
	$nombre="";
	$correo="";
	$tema="";
	if (isset($_POST["nombre"]) && isset($_POST["correo"]) && isset($_POST["tema"]))
	{
		$nombre=$_POST["nombre"];
		$correo=$_POST["correo"];
		$tema=$_POST["tema"];
		$validarVariables=$contacto->validar($nombre,$correo,$tema);
		$errores=0;
		if (!$validarVariables[0]) 
		{
			$nombre="";
			$errores+=1;
		}
		if (!$validarVariables[1]) 
		{
			$correo="";
			$errores+=1;
		}
		if (!$validarVariables[2]) 
		{
			$tema="";
			$errores+=1;
		}

		echo '<div class="container">';
		echo '<div class="clearfix">&nbsp;</div>';
		echo '<div class="row">';
		echo '<div class="col">';

		if ($errores>0)
		{
			echo '<h5 class="error">Datos inv&aacute;lidos, revise sus par&aacute;metros de ingreso.</h5>';
		}
		else
		{
			echo '<h5>&iexcl;Comentario registrado con &eacute;xito!</h5>';	
			$contacto->registrar($nombre,$correo,$tema);
		}
		echo '</div>';
		echo '</div>';
		echo '</div>';
	}
?>
<div class="container">
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col">
			<form class="row g-3 needs-validation" action="contacto.php" method="POST" novalidate>
			  <div class="col-md-4">
			    <label for="nombre" class="form-label">Nombre</label>
			    <input type="text" name="nombre" class="form-control" value="<?php echo $nombre; ?>" id="nombre" required>
			    <div class="invalid-feedback">
			      Ingrese un nombre v&aacute;lido.
			    </div>
			  </div>
			  <div class="col">
			    <label for="correo" class="form-label">Correo electrónico</label>
			    <input type="text" name="correo" class="form-control" id="correo" value="<?php echo $correo; ?>" required>
			    <div class="invalid-feedback">
			      Ingrese un correo electr&oacute;nico v&aacute;lido.
			    </div>
			  </div>
			  <div class="col-12">
			    <label for="tema" class="form-label">Asunto</label>
			    <textarea name="tema" class="form-control" id="floatingTextarea2" placeholder="Deje su comentario" style="height: 250px"><?php echo $tema; ?></textarea>
			  </div>
			  <div class="col-12">&nbsp;</div>
			  <div class="col-12">
			    <button class="btn btn-primary" type="submit">Registrar comentario</button>
			  </div>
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
	<hr>
	<div class="row text-center">
		<div class="col">
			<h5>Puedes contactar con nosotros por WhatsApp</h5>
		</div>
	</div>
	<div class="row text-center">
		<div class="col">
			<a href="https://api.whatsapp.com/send?phone=593986790471&text=Hola,%20quiero%20contactar%20con%20ustedes." class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
				<i class="fa fa-whatsapp" style="color: white;"></i> Contacto
			</a>
		</div>
	</div>
	<hr>
	<div class="row text-center">
		<div class="col">
			<h5>S&iacute;guenos en nuestras redes sociales</h5>
		</div>
	</div>
	<div class="row text-center">
		<div class="col">
			<a href="https://www.facebook.com/mecsistel" class="btn btn-primary btn-lg boton" role="button" aria-pressed="true" target="_blank"><i class="fa fa-facebook" style="color: white; text-align: center;"></i>
			</a>
		</div>
		<div class="col">
			<a href="https://twitter.com/mecsistel_ec" class="btn btn-info btn-lg boton" role="button" aria-pressed="true" target="_blank"><i class="fa fa-twitter" style="color: white; text-align: center;"></i>
			</a>
		</div>
		<div class="col">
			<a href="https://www.instagram.com/mecsistel/" class="btn btn-warning btn-lg boton" role="button" aria-pressed="true" target="_blank"><i class="fa fa-instagram" style="color: white; text-align: center;"></i>
			</a>
		</div>
		<div class="col">
			<a href="https://www.youtube.com/channel/UC1vrsDZH5GzBVNe38VC3zbQ" class="btn btn-danger btn-lg boton" role="button" aria-pressed="true" target="_blank"><i class="fa fa-youtube" style="color: white; text-align: center;"></i>
			</a>
		</div>
	</div>
</div>