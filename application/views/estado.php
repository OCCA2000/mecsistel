<?php
$estado_dispositivo=$dispositivos->obtenerEstadoDispositivo($dispositivo);
echo $estado_dispositivo;

$estado_actuadores=$actuadores->obtenerEstadoActuadores($dispositivo);

foreach ($estado_actuadores as $estado_actuador) 
{
	echo ';';
	echo $estado_actuador;
}
