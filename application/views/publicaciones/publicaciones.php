<link rel="stylesheet" href="<?php echo URL?>public/css/publicaciones.css">
<div class="container">
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col">
			<h1>&Uacute;ltima publicaci&oacute;n</h1>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col">
			<div class="card mb-3">
			  <img src="<?php echo URL?>public/img/publicaciones/<?php echo $ultimaPublicacion->getPub_imagen1() ?>" class="card-img-top" alt="...">
			  <div class="card-body">
			    <h5 class="card-title"><?php echo $ultimaPublicacion->getPub_titulo()?></h5>
			    <p class="card-text"><?php echo $ultimaPublicacion->getPub_extracto() ?></p>
			    <p class="text-center"><a href="<?php echo URL ?>PublicacionesController/publicacion/<?php echo $ultimaPublicacion->getPub_id() ?>/<?php //echo $ultimaPublicacion->getPub_titulo()?>" class="btn btn-primary">Leer m&aacute;s</a></p>
			    <p class="card-text text-right"><small class="text-muted">&Uacute;ltima edici&oacute;n: 
			    	<?php 
			    		$fecha = $ultimaPublicacion->getLastkey_date();
			    		echo substr($fecha, 0,11);
			    		echo "a las";
			    		echo substr($fecha, 10,6);
			     ?></small></p>
			  </div>
			</div>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col">
			<h1>Categor&iacute;as</h1>
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col">
			<div class="container">
			<div class="row">
			  <div class="col-12">
			    <div class="list-group" id="list-tab" role="tablist">
			    	<?php 
			    	$contador=1;
			    	foreach ($categorias as $categoria) 
			    	{
			    		if($contador==1)
			    		{
			    			echo '<a class="list-group-item list-group-item-action list-group-item-dark active" id="list-'.$contador.'-list" data-toggle="list" href="#list-'.$contador.'" role="tab" aria-controls="1">'.$categoria.'</a>';
			    		}
			    		else
			    		{
			    			echo '<a class="list-group-item list-group-item-action list-group-item-dark" id="list-'.$contador.'-list" data-toggle="list" href="#list-'.$contador.'" role="tab" aria-controls="1">'.$categoria.'</a>';
			    		}
			    		$contador++;
			    	}
			    	?>
			    </div>
			  </div>
		</div>
	</div>
</div>
<div class="container">
	<div class="row">
		<div class="clearfix">&nbsp;</div>
	</div>
</div>
<div class="container">
	<div class="row">
		<div class="col-12">
			    <div class="tab-content" id="nav-tabContent">
			    	<?php 
			    	$contador=1;
			    	foreach ($identificadores as $identificador) 
			    	{
			    		if($contador==1)
			    		{
			    			echo '<div class="tab-pane fade show active" id="list-'.$contador.'" role="tabpanel" aria-labelledby="list-'.$contador.'-list">';
				    		foreach ($mostrarPublicaciones as $publicacion) 
				    		{
				    			if($publicacion->getPub_seccion()==$identificador)
				    			{
				    				echo '<div class="card mb-3">
											  <img src="'.URL.'public/img/publicaciones/'.$publicacion->getPub_imagen1().'" class="card-img-top" alt="...">
											  <div class="card-body">
											    <h5 class="card-title">'.$publicacion->getPub_titulo().'</h5>
											    <p class="card-text">'.$publicacion->getPub_extracto().'</p>
											    <p class="text-center"><a href="'.URL.'PublicacionesController/publicacion/'.$publicacion->getPub_id().'/'.$publicacion->getPub_titulo().'" class="btn btn-primary">Leer m&aacute;s</a></p>
											    <p class="card-text text-right"><small class="text-muted">&Uacute;ltima edici&oacute;n: ';
											    		$fecha = $publicacion->getLastkey_date();
											    		echo substr($fecha, 0,11);
											    		echo "a las";
											    		echo substr($fecha, 10,6);
											     echo '</small></p>
											  </div>
											</div>';
								}
				    		}
				    		echo '</div>';
				    	}			    		
			    		else
			    		{
			    			echo '<div class="tab-pane fade" id="list-'.$contador.'" role="tabpanel" aria-labelledby="list-'.$contador.'-list">';
				    		foreach ($mostrarPublicaciones as $publicacion) 
				    		{
				    			if($publicacion->getPub_seccion()==$identificador)
				    			{
				    				echo '<div class="card mb-3">
											  <img src="'.URL.'public/img/publicaciones/'.$publicacion->getPub_imagen1().'" class="card-img-top" alt="...">
											  <div class="card-body">
											    <h5 class="card-title">'.$publicacion->getPub_titulo().'</h5>
											    <p class="card-text">'.$publicacion->getPub_extracto().'</p>
											    <p class="text-center"><a href="'.URL.'PublicacionesController/publicacion/'.$publicacion->getPub_id().'/'.$publicacion->getPub_titulo().'" class="btn btn-primary">Leer m&aacute;s</a></p>
											    <p class="card-text text-right"><small class="text-muted">&Uacute;ltima edici&oacute;n: ';
											    		$fecha = $publicacion->getLastkey_date();
											    		echo substr($fecha, 0,11);
											    		echo "a las";
											    		echo substr($fecha, 10,6);
											     echo '</small></p>
											  </div>
											</div>';
								}
				    		}
				    		echo '</div>';
			    		}
			    		$contador++;
			    	}
			    	?>
			    </div>
			  </div>
			</div>
		</div>
		</div>

</div>