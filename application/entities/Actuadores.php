<?php
namespace entities;

class Actuadores
{
	private $act_id;
	private $act_dispositivo;
	private $act_actuador;
	private $act_estado;

	public function getAct_id()
	{
		return $this->act_id;
	}

	public function getAct_dispositivo()
	{
		return $this->act_dispositivo;
	}

	public function getAct_actuador()
	{
		return $this->act_actuador;
	}

	public function getAct_estado()
	{
		return $this->act_estado;
	}

	public function setAct_id($act_id)
	{
		$this->act_id=$act_id;
	}

	public function setAct_dispositivo($act_dispositivo)
	{
		$this->act_dispositivo=$act_dispositivo;
	}

	public function setAct_actuador($act_actuador)
	{
		$this->act_actuador=$act_actuador;
	}

	public function setAct_estado($act_estado)
	{
		$this->act_estado=$act_estado;
	}
}