<link rel="stylesheet" type="text/css" href="<?php echo URL?>public/css/inicio.css">
<div class="container">
      <div class="row">
        <div class="col-lg-3 d-none d-lg-block azul">
          <h3>Cursos</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 d-none d-lg-block columna">
          	<?php
		  		$cursos->mostrar();
			?>
        </div>
        <div class="col-xs-12 col-lg-9">
        	<div class="container espaciado">
        	<div class="row">
	        	<div class="col-lg-1 d-none d-lg-block"></div>
	        	<div class="col-xs-12 col-lg-10">
	        		<div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
					  <div class="carousel-inner">
					    <div class="carousel-item active">
					    	<div class="row">
					    		<div class="col-sm-5 d-none d-sm-block">
					    			<h2 class="derecha">¡GRAN OFERTA!</h2>
					    			<p class="derecha">Descuento: 10 %</p>
					    			<p>La impresión 3D al alcance de tus manos.</p>
					    			<a href="https://bit.ly/2JCTNLe" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
					    			<i class="fa fa-whatsapp" style="color: white;"></i> Cont&aacute;ctanos
					    			</a>
					    		</div>
					    		<div class="col-xs-12 col-sm-7">
						        	<img src="<?php echo URL?>public/img/portada/A10.png" class="d-block w-100" alt="...">				    			
					    		</div>
					    	</div>
					    	<div class="row d-sm-none d-block" align="center">
					    		<div class="col" style="position: relative; top: 5px; height: 55px;">
									<a href="https://bit.ly/2JCTNLe" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
										<i class="fa fa-whatsapp" style="color: white;"></i> Cont&aacute;ctanos
									</a>	    			
					    		</div>
					    	</div>
					    </div>
					    <div class="carousel-item">
					      <div class="row">
					    		<div  class="col-sm-7 col-xs-12">
					    			<img src="<?php echo URL?>public/img/portada/PLA.png" class="d-block w-100" alt="...">
					    		</div>
					    		<div class="col-sm-5 d-none d-sm-block">	
					    			<h2 class="izquierda">¡AQUÍ PLA!</h2>
					    			<p class="izquierda">A tan solo $20</p>
					    			<p>Filamentos de todos los colores.</p>				    				<a href="https://bit.ly/3hEapPb" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
					    			<i class="fa fa-whatsapp" style="color: white;"></i> Escr&iacute;benos
					    			</a>			    			
					    		</div>
					    	</div>
					    	<div class="row d-sm-none d-block" align="center">
					    		<div class="col" style="position: relative; top: 5px; height: 55px;">
									<a href="https://bit.ly/3hEapPb" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
										<i class="fa fa-whatsapp" style="color: white;"></i> Escr&iacute;benos
									</a>	    			
					    		</div>
					    	</div>
					    </div>
					    <div class="carousel-item">
					    	<div class="row">
					    		<div class="col-sm-5 d-none d-sm-block">
					    			<h2 class="derecha">¡CON WIFI!</h2>
					    			<p class="derecha">Descuento: 15 %</p>
					    			<p>¡Imprime a dos colores y tiene control inalámbrico!</p>
					    			<a href="https://bit.ly/355ffAa" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
					    			<i class="fa fa-whatsapp" style="color: white;"></i> Cont&aacute;ctanos
					    			</a>
					    		</div>
					    		<div class="col-xs-12 col-sm-7">
						        	<img src="<?php echo URL?>public/img/portada/A30M.png" class="d-block w-100" alt="...">				    			
					    		</div>
					    	</div>
					    	<div class="row d-sm-none d-block" align="center">
					    		<div class="col" style="position: relative; top: 5px; height: 55px;">
									<a href="https://bit.ly/355ffAa" class="btn btn-success btn-lg boton" role="button" aria-pressed="true" target="_blank">
										<i class="fa fa-whatsapp" style="color: white;"></i> Cont&aacute;ctanos
									</a>	    			
					    		</div>
					    	</div>
					    </div>
					  </div>
					</div>
	        	</div>
        	</div>
        </div>
        <br>
        <div class="row d-none d-lg-none d-xl-block">
        	<div class="col-sm-12">
        		<div class="container caja">
        			<div class="row">
        				<div class="col-8 text-right">
        					<h3 class="carta h3-caja">Visita nuestra tienda en l&iacute;nea</h3>
        				</div>
        				<div class="col-4 text-center">
        					<a href="<?php echo URL?>DefaultController/dispositivos/" class="btn btn-primary btn-lg">Clic aqu&iacute;</a>
        				</div>
        			</div>
        		</div>
        	</div>
        </div>
        <div class="row d-xl-none d-lg-block">
		  <div class="col-sm-12">
		    <div class="card text-center carta">
		      <div class="card-body">
		        <h3 class="card-title carta">¡Entra a nuestra tienda en l&iacute;nea!</h3>
		        <p class="card-text carta">Productos que todo ingeniero necesita.</p>
		        <a href="<?php echo URL?>DefaultController/dispositivos/" class="btn btn-primary">Clic aqu&iacute;</a>
		      </div>
		    </div>
		  </div>
		</div>
        </div>
      </div>
</div>
<br>
<div class="container">
	<div class="row">
		<div class="col-lg-3 d-none d-lg-block azul">
          <h3>Dispositivos</h3>
        </div>
        <div class="col-12 col-lg-9">
        	<h3 class="azul">&Uacute;ltimos art&iacute;culos</h3>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-3 d-none d-lg-block columna">
          	<?php
		  		$productos->tipos();
			?>
		</div>
		<div class="col-12 col-lg-9" align="center">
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
		        <br>
		        <div class="row d-none d-lg-none d-xl-block">
		        	<div class="col-sm-12">
		        		<div class="container caja">
		        			<div class="row">
		        				<div class="col-8 text-center">
		        					<h3 class="carta h3-caja">Explora más artículos</h3>
		        				</div>
		        				<div class="col-4 text-center">
		        					<a href="<?php echo URL?>PublicacionesController/index/" class="btn btn-primary btn-lg">Clic aquí</a>
		        				</div>
		        			</div>
		        		</div>
		        	</div>
		        </div>
		        <div class="row d-xl-none d-lg-block">
				  <div class="col-sm-12">
				    <div class="card text-center carta">
				      <div class="card-body">
				        <h3 class="card-title carta">¿Buscas artículos interesantes?</h3>
				        <p class="card-text carta">Entérate sobre temas de ingeniería.</p>
				        <a href="<?php echo URL?>PublicacionesController/index/" class="btn btn-primary">Clic aquí</a>
				      </div>
				    </div>
				  </div>
				</div>
			</div>
		</div>
	</div>
</div>
<br>
<?php
$ultimo=$productos->ultimoValor();
$ultimo=$ultimo+1;
$productoNuevo=array();
$productoNuevo[0]=$productos->dispositivoRequerido($ultimo);
$productoNuevo[1]=$productos->dispositivoRequerido($ultimo-1);
$productoNuevo[2]=$productos->dispositivoRequerido($ultimo-2);
$productoNuevo[3]=$productos->dispositivoRequerido($ultimo-3);
?>
<div class="container">
	<div class="row">
		<div class="col">
			<h3 class="azul">Nuevos productos</h3>
		</div>
	</div>
	<div class="clearfix">&nbsp;</div>
	<div class="row text-center">
		<div class="col d-none d-md-block productos">
			<table class="table table-borderless">
			  <tbody>
			    <tr>
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle" width="1140px"><img src="'.URL.'public/img/productos/'.$producto->getPro_imagen().'" class="img-fluid" alt="Responsive image"></td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="titulo">';
			    		echo $producto->getPro_nombre();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="precio">$ ';
			    		echo $producto->getPro_precio();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<a href="'.URL.'ProductoController/preventa/'.$producto->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			  </tbody>
			</table>
		</div>
		<div class="col d-md-none productos">
			<table class="table table-borderless">
			  <tbody>
			    <tr>
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle" width="1140px"><img src="'.URL.'public/img/productos/'.$productoNuevo[$i]->getPro_imagen().'" class="img-fluid" alt="Responsive image"></td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="titulo">';
			    		echo $productoNuevo[$i]->getPro_nombre();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="precio">$ ';
			    		echo $productoNuevo[$i]->getPro_precio();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<a href="'.URL.'ProductoController/preventa/'.$productoNuevo[$i]->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle" width="1140px"><img src="'.URL.'public/img/productos/'.$productoNuevo[$i]->getPro_imagen().'" class="img-fluid" alt="Responsive image"></td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="titulo">';
			    		echo $productoNuevo[$i]->getPro_nombre();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="precio">$ ';
			    		echo $productoNuevo[$i]->getPro_precio();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<a href="'.URL.'ProductoController/preventa/'.$productoNuevo[$i]->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			  </tbody>
			</table>
		</div>
	</div>
</div>
<?php
$i=0;
foreach ($productoNuevo as $producto)
{
	$productoNuevo[$i]=$productos->dispositivoRequerido(rand(1,$ultimo));
	$i++;
}
?>
<div class="container">
	<div class="row">
		<div class="col-12">
			<h3 class="azul">Otros productos</h3>
		</div>
	</div>
	<div class="clearfix">&nbsp;</div>
	<div class="row text-center">
		<div class="col d-none d-md-block productos">
			<table class="table table-borderless">
			  <tbody>
			    <tr>
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle" width="1140px"><img src="'.URL.'public/img/productos/'.$producto->getPro_imagen().'" class="img-fluid" alt="Responsive image"></td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="titulo">';
			    		echo $producto->getPro_nombre();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="precio">$ ';
			    		echo $producto->getPro_precio();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	foreach ($productoNuevo as $producto)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<a href="'.URL.'ProductoController/preventa/'.$producto->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			  </tbody>
			</table>
		</div>
		<div class="col d-md-none productos">
			<table class="table table-borderless">
			  <tbody>
			    <tr>
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle" width="1140px"><img src="'.URL.'public/img/productos/'.$productoNuevo[$i]->getPro_imagen().'" class="img-fluid" alt="Responsive image"></td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="titulo">';
			    		echo $productoNuevo[$i]->getPro_nombre();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="precio">$ ';
			    		echo $productoNuevo[$i]->getPro_precio();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=0; $i < 2; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<a href="'.URL.'ProductoController/preventa/'.$productoNuevo[$i]->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle" width="1140px"><img src="'.URL.'public/img/productos/'.$productoNuevo[$i]->getPro_imagen().'" class="img-fluid" alt="Responsive image"></td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="titulo">';
			    		echo $productoNuevo[$i]->getPro_nombre();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr>
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<div class="precio">$ ';
			    		echo $productoNuevo[$i]->getPro_precio();
			    		echo '</div>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			    <tr class="gris">
			    	<?php
			    	for ($i=2; $i < 4; $i++)
			    	{
			    		echo '<td class="align-middle">';
			    		echo '<a href="'.URL.'ProductoController/preventa/'.$productoNuevo[$i]->getPro_id().'" class="btn btn-primary">A&ntilde;adir al carrito</a>';
			    		echo '</td>';
			    	}
			      	?>
			    </tr>
			  </tbody>
			</table>
		</div>
	</div>
	<div class="clearfix">&nbsp;</div>
	<div class="row">
		<div class="col text-center">
			<a href="<?php echo URL?>DefaultController/dispositivos/" class="btn btn-primary btn-lg">Ver más</a>
		</div>
	</div>
</div>