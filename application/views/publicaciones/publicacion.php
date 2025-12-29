<link rel="stylesheet" href="<?php echo URL?>public/css/publicacion.css">
<div class="container">
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col">
			<h1><?php echo $mostrarPublicaciones->getPub_titulo() ?></h1>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col">
			<div>
				<figure class="figure">
				  <img src="<?php echo URL?>public/img/publicaciones/<?php echo $mostrarPublicaciones->getPub_imagen1() ?>" class="figure-img img-fluid rounded" alt="...">
				  <!--<figcaption class="figure-caption center">A caption for the above image.</figcaption>-->
				</figure>
			</div>
		</div>
	</div>
	<div class="row">
		<div class="col">
			<div class="justify">
				<?php echo $mostrarPublicaciones->getPub_detalle() ?>
			</div>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col">
			<h2>Más art&iacute;culos</h2>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col-12" align="center">
			<div class="container espaciado">
				<div class="row">
					<div class="card-group">
					  <?php
					  		$ultimo=$publicaciones->ultimoValor();
					  		$resta=0;
					  		$i=3;
					  		while (true) 
					  		{ 
					  			$ultimoRestado=$ultimo-$resta;
					  			if($ultimoRestado==$mostrarPublicaciones->getPub_id())
					  			{
					  				$i++;
					  				$resta++;
					  				$ultimoRestado=$ultimo-$resta;
					  			}
					  			$probar=$publicaciones->comprobarValor($ultimoRestado);
					  			if($probar==1)
					  			{
						  			echo '<div class="card carta">';
						  			$publicacion=$publicaciones->publicacionCarta($ultimoRestado);
						  			echo '<img src="'.URL.'public/img/publicaciones/'.$publicacion->getPub_imagen2().'" class="card-img-top" alt="...">
									    <div class="card-body">
									      <h5 class="card-title">'.$publicacion->getPub_titulo().'</h5>
									      <p class="card-text">'.$publicacion->getPub_extracto().'</p>
									    </div>';
//									echo    '<div class="card-footer"><a href="'.URL.'PublicacionesController/publicacion/'.$publicacion->getPub_id().'/'.$publicacion->getPub_titulo().'" class="btn btn-primary">Más información</a></div>';
									echo    '<div class="card-footer"><a href="'.URL.'PublicacionesController/publicacion/'.$publicacion->getPub_id().'" class="btn btn-primary">Más información</a></div>';
									echo '</div>';
						    		$resta++;
					    		}
					    		else
					    		{
					    			$resta++;
					    			$i++;
					    		}
					    		if($resta>=$i)
					    			break;
					  		}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>