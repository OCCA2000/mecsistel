<?php
namespace entities;

class Dispositivos
{
	private $dis_id;
	private $dis_dispositivo;
	private $dis_estado;

	public function getDis_id()
	{
		return $this->dis_id;
	}

	public function getDis_dispositivo()
	{
		return $this->dis_dispositivo;
	}

	public function getDis_estado()
	{
		return $this->dis_estado;
	}

	public function setDis_id($dis_id)
	{
		$this->dis_id=$dis_id;
	}

	public function setDis_dispositivo($dis_dispositivo)
	{
		$this->dis_dispositivo=$dis_dispositivo;
	}

	public function setDis_estado($dis_estado)
	{
		$this->dis_estado=$dis_estado;
	}
}