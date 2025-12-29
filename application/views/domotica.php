<script type="text/javascript" src="<?php echo URL?>public/js/inicio.js"></script>
<div class="container">
	<div class="row">
		<div class="col">
			&nbsp;
		</div>
	</div>
</div>
<div class="container">
	<div class="row">
		<div class="col text-center">
			<h1>ESP32</h1>
		</div>
	</div>
	<?php
		for ($i=1;$i<=$cantidadDispositivos;$i++)
		{
			$estado_dispositivo=$dispositivos->obtenerEstadoDispositivo($i);
	?>
	<div class="row">
		<div class="col">
			<hr>
		</div>
	</div>
	<div class="row text-center">
		<div class="col">
			<h3>Dispositivo <?php echo $i ?></h3>
		</div>
		<?php 
			if($estado_dispositivo==2)
			{ 
		?>
		<div class="col">
			<a href="<?php echo URL?>DispositivosController/encenderDispositivo/<?php echo $i?>" class="btn btn-primary">Encender</a>
		</div>
		<?php 
			}
			else
			{ 
		?>
		<div class="col">
			<a href="<?php echo URL?>DispositivosController/apagarDispositivo/<?php echo $i?>" class="btn btn-danger">Apagar</a>
		</div>
		<?php } ?>
	</div>
	<?php 
		if($estado_dispositivo==1)
		{
		$estado_actuadores=$actuadores->obtenerEstadoActuadores($i);
		$actuador=1;
		if(count($estado_actuadores)>0)
		{
?>
	<div class="row text-center">
		<div class="col-2"></div>
		<div class="col">
			<div class="container">
<?php 
		foreach ($estado_actuadores as $estado_actuador) 
		{
	 ?>
				 <div class="row">
					<div class="col">
						<hr>
					</div>
				</div>
				<div class="row">
					<div class="col">
						<h4>Foco <?php echo $actuador ?></h4>
					</div>
					<?php
					if ($estado_actuador==2)
					{
					?>
					<div class="col">
						<a href="<?php echo URL?>ActuadoresController/encenderActuador/<?php echo $i?>/<?php echo $actuador?>" class="btn btn-primary">Encender</a>
					</div>
					<?php
					}
					else
					{
					?>
					<div class="col">
						<a href="<?php echo URL?>ActuadoresController/apagarActuador/<?php echo $i?>/<?php echo $actuador?>" class="btn btn-danger">Apagar</a>
					</div>
					<?php } ?>
				</div>
	<?php 
		$actuador++;
		} ?>
			</div>
		</div>
		<div class="col-2"></div>
	</div>
	<?php }}} ?>
</div>