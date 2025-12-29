<link rel="stylesheet" type="text/css" href="<?php echo URL?>public/css/curso.css">
<?php
if(isset($result))
{

	echo 
'<div class="container-fluid">
<div class="row cur-fondo-gris">
	<div class="col-md-2 d-none d-md-block">
		<img src="'.URL.'public/img/cursos/MexisExpone.png" class="d-block w-100 mexis" alt="...">
	</div>
	<div class="col-12 col-md-8">
		<div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
		  <div class="carousel-inner">
		    <div class="carousel-item active">
		        <img src="'.URL.'public/img/cursos/'.$mostrarCurso->getCur_imagen1().'" class="d-block w-100 carrusel" alt="...">
		    </div>
		  </div>
		</div>
	</div>
	<div class="col-md-2 d-none d-md-block">
		<img src="'.URL.'public/img/cursos/SistelExpone.png" class="d-block w-100 sistel" alt="...">
	</div>
</div>
</div>';  
    echo "<h1>";
    echo $mostrarCurso->getCur_nombre();
    echo "</h1>";
    echo "<hr>";
    echo $mostrarCurso->getCur_detalle();
    echo '<hr>';
    echo '<div class="col-12 text-center">
			<a href="'.URL.'DefaultController/cursos" class="btn btn-primary btn-lg boton" role="button" aria-pressed="true">
			Buscar m&aacute;s cursos
			</a>
		</div>';
    echo "</div>";
    echo "</div>";
}
else 
{
    echo '<h1>Cursos</h1>';
    echo '<hr>';
    $conjuntoCursos=$cursos->model->getCursos();
    foreach ($conjuntoCursos as $curso)
    {
    echo '<div class="container">
			<div class="row">
				<div class="col d-none d-sm-block">
					<h4>'.$curso->getCur_nombre().'<h4>
				</div>
                <div class="col d-block d-sm-none text-center">
					<h4>'.$curso->getCur_nombre().'<h4>
				</div>
			</div>
			<div class="row">
				<div class="col-12 order-last col-sm-7 order-sm-first col-md-8 col-lg-9">
					'.$curso->getCur_extracto().'
					<a href="'.URL.'CursoController/index/'.$curso->getCur_id().'" class="btn btn-primary btn-lg">Ver m&aacute;s</a>
				</div>
				<div class="col-12 order-first col-sm-5 order-sm-last col-md-4 col-lg-3">
					<a href="'.URL.'CursoController/index/'.$curso->getCur_id().'">
						<img src="'.URL.'public/img/cursos/'.$curso->getCur_imagen2().'" class="img-fluid" alt="Responsive image">
					</a>
				</div>
			</div>
		</div>
        <hr>';
    }
}
?>